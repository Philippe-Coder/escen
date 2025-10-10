<?php

namespace App\Http\Controllers\Api;

use App\Enums\DemandeStatutEnum;
use App\Enums\TripStatutEnum;
use App\Enums\TypeTrajetEnum;
use App\Http\Controllers\Controller;
use App\Http\Requests\Api\Trips\{TrajetUserApiRequest, TrajetUserApiUpdateRequest};
use App\Http\Resources\{HistoricalResource, TrajetUserResource};
use App\Models\{Activity, Box, BoxUser, Trajet, TrajetUser, User};
use App\Notifications\NotifyOtherInitiatorThatAnAppliquantHasBeenAccepted;
use App\Notifications\Trips\{ReservationCanceledNotification,
	TripIntegrationRequestNotification,
	TripIntegrationValidationNotification};
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Http\{Request, Response};
use OpenApi\Attributes as OA;
use Throwable;

class TrajetUserApiController extends Controller
{
    /**
     * Retourne toutes les demandes de réservation reçues par l'initiateur (statut pending ou accepted)
     */
    public function received(Request $request)
    {
        $user = $request->user();
        $reservations = \App\Models\TrajetUser::whereHas('trajet', function($q) use ($user) {
            $q->where('user_id', $user->id);
        })
        ->whereIn('status', [
            \App\Enums\DemandeStatutEnum::PENDING,
            \App\Enums\DemandeStatutEnum::ACCEPTED
        ])
        ->with(['trajet', 'appliquant'])
        ->latest()
        ->get();
        return \App\Http\Resources\TrajetUserResource::collection($reservations);
    }


	/**
	 * Retourne la liste des réservations faites par un utilisateur
	 * @return HistoricalResource
	 */
	public function index(): HistoricalResource
	{
		return new HistoricalResource(null);
	}

	/**
	 * @OA\Post(
	 *     path="/api/reservations",
	 *     tags={"Réservations"},
	 *     summary="Enregistre une demande de réservation pour un trajet",
	 *     description="Permet à un utilisateur de faire une demande de réservation pour un trajet spécifique.",
	 *     @OA\RequestBody(
	 *         required=true,
	 *         @OA\MediaType(
	 *             mediaType="application/json",
	 *             @OA\Schema(
	 *                 type="object",
	 *                 @OA\Property(property="trajetId", type="integer", example=1, description="ID du trajet pour la réservation"),
	 *                 @OA\Property(property="places", type="integer", example=1, description="Le nombre de places désirées par l'utilisateur"),
	 *             )
	 *         )
	 *     ),
	 *     @OA\Response(
	 *         response=201,
	 *         description="Demande de réservation créée avec succès",
	 *         @OA\JsonContent(ref="#/components/schemas/TrajetUserResource")
	 *     ),
	 *     @OA\Response(
	 *         response=422,
	 *         description="Erreur de validation des données",
	 *         @OA\JsonContent(
	 *             @OA\Property(property="error", type="string", example="Validation failed.")
	 *         )
	 *     ),
	 *     @OA\Response(
	 *         response=500,
	 *         description="Erreur interne du serveur",
	 *         @OA\JsonContent(
	 *             @OA\Property(property="error", type="string", example="Internal server error.")
	 *         )
	 *     )
	 * )
	 */

	public function store(Request $request): Response|TrajetUserResource
	{
		if (($validator = TrajetUserApiRequest::validate())->fails()) {
			return __422($validator->errors()->first());
		}

		/**
		 * @var User $user
		 * @var Activity $activity
		 */

		$activity = $request->get('trajet')->activity;

		$user = $request->user();

		if ($user->papers()->doesntExist()) {
			return __403(__("Vous devez avoir vos papiers d'identité validés pour faire une demande de trajet"));
		}

		if ($user->is_validated) {
			return __403(__("Vous devez avoir vos papiers d'identité validés pour faire une demande de trajet"));
		}

		// Arrête de la procédure si l'utilisateur a déjà une demande non validée
		if (TrajetUser::query()
			->where('user_id', auth()->id())
			->where('trajet_id', $request->input('trajet')->id)
			->whereIn('status', DemandeStatutEnum::only([0, 1]))
			->exists()
		) {
			return __403(__('Vous avez déjà fait une demande de réservation pour ce trajet.'));
		}

		if ($activity->trajets()
			->where('user_id', auth()->id())
			->whereNotNull('ended_at')
			->exists()
		) {
			return __403('Vous ne pouvez faire de demande de réservation pour une activité sur laquelle vous avez déjà fait une proposition de trajet encore disponible.');
		}

		try {
			/**
			 * @var TrajetUser $reservation
			 */
			$reservation = TrajetUser::query()->create([
				'user_id' => auth()->id(),
				'trajet_id' => $request->input('trajet')->id,
				'activity_id' => $request->input('trajet')->activity_id,
				'asked_places' => $request->input('places'),
				'status' => DemandeStatutEnum::PENDING,
				'created_at' => now()
			]);

			($initiator = $request->get('trajet')->initiator)
				->notify(new TripIntegrationRequestNotification(
					$initiator->getFullName(),
					$request->input('places'),
					$user->getFullName(),
					$request->get('trajet')->activity,
					TypeTrajetEnum::from($request->get('trajet')->type),
					$initiator->locale
				));
		} catch (Throwable $exception) {
			return __500($exception->getMessage());
		}
		return new TrajetUserResource($reservation);
	}

	public function get(string $slug): Response|TrajetUserResource
	{
		if (!$reservation = TrajetUser::query()->firstWhere('slug', $slug)) {
			return __404();
		}

		return new TrajetUserResource($reservation->load('user'));
	}

	public function cancel(string $slug): Response
	{
		/**
		 * @var TrajetUser $reservation
		 */
		if (!$reservation = TrajetUser::query()->firstWhere(['slug' => $slug])) {
			return __404();
		}

		$trajet = $reservation->trajet;

		if ($reservation->status === DemandeStatutEnum::CANCELED or $trajet->status === TripStatutEnum::CANCELED) {
			return __422(__("Vous ne pouvez plus annuler ce trajet"));
		}

		try {

			// if (now()->isAfter($trajet->activity->getAttribute('date'))) {
			// 	return __422(__("Cette action n'est plus disponible"));
			// }

			// Augmenter le nombre de places disponibles avec le nombre de places demandées
			if ($reservation->status === DemandeStatutEnum::ACCEPTED) {
				$trajet->update(['given_places' => $trajet->getAttribute('given_places') - $reservation->getAttribute('asked_places')]);
			}

			// Notification de l'initiateur du trajet
			($initiator = $trajet->initiator)->notify(new ReservationCanceledNotification(
				$initiator->locale,
				($appliquant = request()->user())->getFullName(),
				$appliquant->gender,
				$initiator->getFullName(),
				$trajet->type,
				$trajet->activity
			));

			// Annuler la demande
			$reservation->update([
				'status' => DemandeStatutEnum::CANCELED,
				'updated_at' => now()
			]);
		} catch (Throwable $exception) {
			return __500($exception->getMessage());
		}

		return __200(data: [
			'endedAt' => formatDatetimeBasedOnLocale($trajet->getAttribute('ended_at'), join: true),
			'canceledAt' => formatDatetimeBasedOnLocale(now())
		], spread: false);
	}

	/**
	 * Permet à l'initiateur du trajet de valider ou non les réservations liées à un de ses trajets
	 * @param Request $request
	 * @param string $slug
	 * @return Response|TrajetUserResource
	 */


	#[OA\Patch(
		path: '/reservations/{slug}',
		summary: 'Valider ou refuser une réservation de trajet',
		requestBody: new OA\RequestBody(
			required: true,
			content: new OA\JsonContent(
				required: [
					'status',
					'initiatorIv',
					'initiatorEncryptedAesKey',
					'initiatorEncryptedPrivateKey',
					'appliquantIv',
					'appliquantEncryptedPrivateKey',
					'appliquantEncryptedAesKey'
				],
				properties: [
					new OA\Property(
						property: 'status',
						type: 'string',
						enum: ['accepted', 'rejected'],
						example: 'accepted'
					),
					new OA\Property(property: 'reason', type: 'string', example: 'Pas assez de place', nullable: true),
					new OA\Property(property: 'initiatorIv', type: 'string', example: 'iv-initiator...'),
					new OA\Property(property: 'initiatorEncryptedAesKey', type: 'string', example: 'key-initiator...'),
					new OA\Property(property: 'initiatorEncryptedPrivateKey', type: 'string', example: 'private-key-initiator...'),
					new OA\Property(property: 'appliquantIv', type: 'string', example: 'iv-appliquant...'),
					new OA\Property(property: 'appliquantEncryptedAesKey', type: 'string', example: 'key-appliquant...'),
					new OA\Property(property: 'appliquantEncryptedPrivateKey', type: 'string', example: 'private-key-appliquant...')
				]
			)
		),
		tags: ['Trajets'],
		parameters: [
			new OA\Parameter(
				name: 'slug',
				description: 'Identifiant unique de la réservation',
				in: 'path',
				required: true,
				schema: new OA\Schema(type: 'string', example: 'd3f1a68b-9a9e-4d7e-b6e8-ef52e5cbd03f')
			),
		],
		responses: [
			new OA\Response(
				response: 200,
				description: 'Réservation mise à jour avec succès',
				content: new OA\JsonContent(ref: '#/components/schemas/TrajetUserResource')
			),
			new OA\Response(
				response: 404,
				description: 'La réservation n\'existe pas'
			),
			new OA\Response(
				response: 422,
				description: 'Erreur de validation ou action interdite'
			),
			new OA\Response(
				response: 500,
				description: 'Erreur interne du serveur'
			)
		]
	)]
	public function update(Request $request, string $slug): Response|TrajetUserResource
	{
		/**
		 * @var TrajetUser $reservation
		 */
		if (!$reservation = TrajetUser::query()->firstWhere('slug', $slug)) {
			return __404(__("La demande de réservation que vous souhaitez manipuler n'existe pas"));
		}

		if (($validator = TrajetUserApiUpdateRequest::validate())->fails()) {
			return __422($validator->errors()->first());
		}

		if ($reservation->getAttribute('updated_at')) {
			return __422(__("Vous ne pouvez effectuer cette action!"));
		}

		$trajet = $reservation->trajet;

		try {
			$decision = $request->enum('status', DemandeStatutEnum::class);
			$reason = $request->input('reason');

			$appliquant = $reservation->appliquant;
			if ($decision === DemandeStatutEnum::ACCEPTED) {

				$activity = $trajet->activity;

				if ($activity->reservations()
					->where('trajet_user.user_id', $appliquant->getAttribute('id'))
					->where('status', DemandeStatutEnum::ACCEPTED)
					->exists()
				) {
					return __422("Cet utilisateur a déjà adhéré à un trajet");
				}

				if ($trajet->getAttribute('places') - $trajet->getAttribute('given_places') < $reservation->getAttribute('asked_places')) {
					return __422(__("Il n'y a plus assez de places disponibles pour cette réservation."));
				} else {
					$reason = null;

					/**
					 * @var Box $box
					 */
					$box = Box::query()->firstOrCreate([
						'trajet_id' => $trajet->getAttribute('id')
					], [
						'activity_id' => $activity->getAttribute('id')
					]);

					// Ajout de l'auteur du trajet à la boîte
					$box->users()->syncWithoutDetaching([auth()->id()]);
					BoxUser::query()->firstOrCreate([
						'user_id' => auth()->id(),
						'box_id' => $box->id
					], [
						'activity_id' => $activity->id,

						// encryptedPrivateKey: clé privée du box qui a été crypté par la clé AES
						'user_encrypted_private_key' => $request->input('initiatorEncryptedPrivateKey'),

						//iv : une liste d'entier qui permet juste de mettre de l'ordre lors du déchiffrement en gros qui
						// agence les choses enfin que le déchiffrement correspondant s'effectue bien
						'iv' => $request->input('initiatorIv'),

						// encryptedAesKey: une clé générée qui permet de chiffrer la clé privée du
						// box et qui est crypté par la clé publique de l'utilisateur
						'encrypted_aes_key' => $request->input('initiatorEncryptedAesKey'),
					]);

					// Ajouter l'utilisateur qui a fait la demande à la boite
					$box->users()->attach([$reservation->getAttribute('user_id')]);

					BoxUser::query()->firstOrCreate([
						'box_id' => $box->id,
						'user_id' => $reservation->getAttribute('user_id')
					], [
						'trajet_user_id' => $reservation->getAttribute('id'),
						'activity_id' => $activity->id,
						'user_encrypted_private_key' => $request->input('appliquantEncryptedPrivateKey'),
						'iv' => $request->input('appliquantIv'),
						'encrypted_aes_key' => $request->input('appliquantEncryptedAesKey'),
					]);

					$trajet->update(['given_places' => $trajet->getAttribute('given_places') + $reservation->getAttribute('asked_places')]);

					$trajet->users()->attach($reservation->getAttribute('user_id'));

					// Notification du demandeur de la réservation
					$this->notifyOtherInitiators($appliquant, $activity, $trajet);
				}
			}

			// Application du statut à la demande
			$reservation->update([
				'status' => $decision,
				'reason' => $reason,
				'updated_at' => now()
			]);

			$appliquant->notify(new TripIntegrationValidationNotification(
				$decision,
				$appliquant->getFullName(),
				$trajet->type,
				$trajet->activity->getAttribute('name'),
				$trajet->getAttribute('departure_time'),
				$request->user()->getFullName(),
				$appliquant->locale,
				$reason,
			));
		} catch (Throwable $exception) {
			return __500($exception->getMessage());
		}
		return new TrajetUserResource($reservation);
	}

	private function notifyOtherInitiators(User $appliquant, Activity $activity, Trajet $trajet): void
	{
		$activity->reservations()
			->where('trajet_user.user_id', $appliquant->getAttribute('id'))
			->where('trajet_user.status', DemandeStatutEnum::PENDING)
			->whereRelation(
				'trajet',
				fn(Builder $builder) => $builder
					->whereNot('user_id', $trajet->getAttribute('user_id'))
					->when($trajet->type !== TypeTrajetEnum::ROUND_TRIP, fn($builder) => $builder->whereNot('type', $trajet->type))
			)
			->with('trajet.initiator')
			->get()
			->each(function (TrajetUser $reservation) use ($appliquant, $activity) {
				$initiator = $reservation->getGiver();
				$initiator->notify(
					new NotifyOtherInitiatorThatAnAppliquantHasBeenAccepted(
						$initiator->getFullName(),
						$appliquant->getFullName(),
						$activity->getAttribute('name'),
						$initiator->locale
					)
				);

				$reservation->update([
					'updated_at' => now(),
					'status' => DemandeStatutEnum::CANCELED,
				]);
			});
	}
}
