<?php

namespace App\Http\Controllers\Api;

use App\Enums\DemandeStatutEnum;
use App\Enums\TripStatutEnum;
use App\Enums\TypeTrajetEnum;
use App\Http\Controllers\Controller;
use App\Http\Requests\Api\Trips\{TrajetUserApiRequest, TrajetUserApiUpdateRequest};
use App\Http\Resources\{HistoricalResource, TrajetUserResource};
use App\Models\{Activity, Box, BoxUser, TrajetUser, User};
use App\Notifications\NotifyOtherInitiatorThatAnAppliquantHasBeenAccepted;
use App\Notifications\Trips\{ReservationCanceledNotification,
	TripIntegrationRequestNotification,
	TripIntegrationValidationNotification};
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Http\{Request, Response};
use Throwable;

class TrajetUserApiController extends Controller
{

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
					$request->get('trajet')->type,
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
			$reason = $request->str('reason')->toString();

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

					BoxUser::query()->firstOrCreate(
						[
							'user_id' => auth()->id()
						],
						[
//							'trajet_user_id' => Str::uuid()->toString(),
							'box_id' => $box->id,
							'activity_id' => $activity->id,
						]
					);

					$box->users()->sync([auth()->id()]);

					BoxUser::query()->create([
						'user_id' => $reservation->getAttribute('user_id'),
						'trajet_user_id' => $reservation->getAttribute('id'),
						'box_id' => $box->id,
						'activity_id' => $activity->id,
					]);

					$box->users()->attach($reservation->getAttribute('user_id'));

					$trajet->update(['given_places' => $trajet->getAttribute('given_places') + $reservation->getAttribute('asked_places')]);

					$trajet->users()->attach($reservation->getAttribute('user_id'));

					$activity->reservations()
						->where('trajet_user.user_id', $appliquant->getAttribute('id'))
						->where('trajet_user.status', DemandeStatutEnum::PENDING)
						->whereRelation(
							'trajet',
							fn(Builder $builder) => $builder
								->whereNot('user_id', $trajet->getAttribute('user_id'))
								->when($trajet->type !== TypeTrajetEnum::ROUND_TRIP, fn($builder) => $builder->whereNot('type', $reservation->trajet->type))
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

			// Application du statut à la demande
			$reservation->update([
				'status' => $decision,
				'reason' => $reason,
				'updated_at' => now()
			]);

			// Notification du demandeur de la réservation

			$appliquant->notify(new TripIntegrationValidationNotification(
				$decision,
				$appliquant->getFullName(),
				$trajet->type,
				$trajet->activity->getAttribute('name'),
				$trajet->getAttribute('departure_time'),
				$request->user()->getFullName(),
				$appliquant->locale,
				$reason?->toString(),
			));
		} catch (Throwable $exception) {
			return __500($exception->getMessage());
		}
		return new TrajetUserResource($reservation);
	}
}
