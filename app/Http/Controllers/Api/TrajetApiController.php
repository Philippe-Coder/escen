<?php

namespace App\Http\Controllers\Api;

use App\Enums\{DemandeStatutEnum, TripStatutEnum, TypeTrajetEnum, UserStatutEnum, UserValidationStatutEnum, VehicleValidationStatutEnum};
use App\Http\Controllers\Controller;
use App\Http\Requests\Api\Trips\TrajetApiRequest;
use App\Http\Resources\TrajetResource;
use App\Jobs\DeletingOrCancelingTripJob;
use App\Jobs\NotifyParticipantsAboutTripUpdateJob;
use App\Jobs\RateTripInitiatorNotificationNotificationJob;
use App\Models\{Box, BoxUser, Location, Scopes\UserChurchDataOnly, Trajet, TrajetUser, User};
use Illuminate\Http\{Request, Resources\Json\AnonymousResourceCollection, Response};
use Illuminate\Support\Str;
use MongoDB\Laravel\Eloquent\Builder;
use Throwable;

class TrajetApiController extends Controller
{

	public function index(): AnonymousResourceCollection
	{
		// Todo trouver une utilité à cette action
		/**
		 * @var User $user
		 */
		$user = request()->user();
		return TrajetResource::collection(
			$user->trajets()
				->with('vehicle')
				->with('reservations.appliquant')
				->withoutGlobalScope(UserChurchDataOnly::class)
				->orderByDesc('created_at')
				->get()
		);
	}

	/**
	 * @OA\Post(
	 *     path="/api/trajets",
	 *     tags={"Trajet"},
	 *     summary="Enregistrer une proposition de trajet",
	 *     description="Cette méthode permet de proposer un nouveau trajet en fournissant les informations nécessaires.",
	 *     @OA\RequestBody(
	 *         required=true,
	 *         @OA\JsonContent(
	 *             required={"departure", "departureTime", "places", "type", "activity", "vehicleId"},
	 *             @OA\Property(property="departure", type="string", description="Lieu de départ du trajet", example="Paris"),
	 *             @OA\Property(property="departureTime", type="string", format="date-time", description="Heure de départ du trajet", example="2024-08-21T08:30:00Z"),
	 *             @OA\Property(property="places", type="integer", description="Nombre de places disponibles", example=3),
	 *             @OA\Property(property="type", type="string", enum={"LONG_DISTANCE", "SHORT_DISTANCE"}, description="Type du trajet"),
	 *             @OA\Property(property="activity", type="object", required={"id", "church_id"},
	 *                 @OA\Property(property="id", type="integer", description="ID de l'activité associée"),
	 *                 @OA\Property(property="church_id", type="integer", description="ID de l'église associée")
	 *             ),
	 *             @OA\Property(property="vehicleId", type="integer", description="ID du véhicule utilisé pour le trajet", example=1)
	 *         )
	 *     ),
	 *     @OA\Response(
	 *         response=200,
	 *         description="Proposition de trajet enregistrée avec succès",
	 *         @OA\JsonContent(ref="#/components/schemas/TrajetResource")
	 *     ),
	 *     @OA\Response(
	 *         response=422,
	 *         description="Erreur de validation",
	 *         @OA\JsonContent(
	 *             @OA\Property(property="message", type="string", example="Le nombre de places est requis.")
	 *         )
	 *     ),
	 *     @OA\Response(
	 *         response=500,
	 *         description="Erreur du serveur",
	 *         @OA\JsonContent(
	 *             @OA\Property(property="message", type="string", example="Erreur lors de l'enregistrement du trajet.")
	 *         )
	 *     ),
	 *     security={
	 *         {"bearerAuth": {}}
	 *     }
	 * )
	 */

	/**
	 * @OA\Get(
	 *     path="/api/trajets/{slug}",
	 *     tags={"Trajet"},
	 *     summary="Récupérer un trajet avec son activité",
	 *     description="Cette méthode permet de récupérer les détails d'un trajet, y compris les informations sur l'activité associée et le véhicule utilisé.",
	 *     @OA\Parameter(
	 *         name="slug",
	 *         in="path",
	 *         required=true,
	 *         description="Slug du trajet",
	 *         @OA\Schema(type="string")
	 *     ),
	 *     @OA\Response(
	 *         response=200,
	 *         description="Détails du trajet récupérés avec succès",
	 *         @OA\JsonContent(ref="#/components/schemas/TrajetResource")
	 *     ),
	 *     @OA\Response(
	 *         response=404,
	 *         description="Trajet non trouvé",
	 *         @OA\JsonContent(
	 *             @OA\Property(property="message", type="string", example="Trajet non trouvé.")
	 *         )
	 *     ),
	 *     security={
	 *         {"bearerAuth": {}}
	 *     }
	 * )
	 */

	public function get(string $slug): Response|TrajetResource
	{

		if (!$trajet = Trajet::query()->firstWhere('slug', $slug)) {
			return __404();
		}

		return new TrajetResource(
			$trajet
				->load('activity', 'vehicle', 'initiator')
				->load(['reservations' => fn($builder) => $builder->without('trajet')])
				->load('reservations.appliquant')
		);
	}

	/**
	 * Récupération d'un trajet avec son activité
	 * @param string $slug
	 * @return Response|TrajetResource
	 */

	/** Enregistrement d'une proposition de trajet
	 *
	 * @param Request $request
	 * @return Response|TrajetResource
	 */
	public function store(Request $request): Response|TrajetResource
	{
		if (($validator = TrajetApiRequest::validate())->fails()) {
			return __422($validator->errors()->first());
		}

		try {
			$time = $request->str('departureDate')->substr(0, 16)->toDate("Y-m-d\TH:i");
		} catch (Throwable) {
			return __422(__("Le format de la date ou de l'heure de départ n'est pas correcte"));
		}

		$endDatetime = $request->input('activity')->end_datetime ?? $request->input('activity')->date->addDay()->setTime(0, 0);

		if ($request->enum('type', TypeTrajetEnum::class) === TypeTrajetEnum::RETURN && $time->isAfter($endDatetime->addHour()))
			return __422(
				__("La date de départ ne peut être après la fin de l'activité", ['date' => formatDatetimeBasedOnLocale($endDatetime)])
			);

		if ($time->isBefore(now()))
			return __422(__("La date de départ ne peut être une date passée"));

		if ($request->input('vehicle')->status !== VehicleValidationStatutEnum::ACCEPTED)
			return __422(__("Vous ne pouvez mettre à disposition un véhicule non validé"));


		/**
		 * @var User $user
		 */
		$user = auth()->user();

		if ($user->papers()->doesntExist()) {
			return __403(__("Vous ne pouvez faire de proposition de trajet tant que vous n'avez pas fournis au moins une pièce d'identité"));
		}

		if ($user->status !== UserValidationStatutEnum::ACCEPTED) {
			return __403(__("Vous ne pouvez faire de proposition de trajet tant que votre identité n'a pas encore été validée"));
		}

		// On vérifie si l'utilisateur a déjà fait une proposition de trajet pour cette activité,
		// et que cette proposition n'a pas encore été modifiée (donc updated_at est null)
		// On vérifie également si c'est un trajet aller-retour, car dans ce cas,
		// on ne peut pas faire une proposition de trajet aller ou retour si on a déjà fait une proposition
		// de trajet aller-retour pour cette même activité.
		if ($user->trajets()
			->where('activity_id', $request->input('activity')->id)
			->whereIn('type', [$request->enum('type', TypeTrajetEnum::class)->value, TypeTrajetEnum::ROUND_TRIP->value])
			->whereNull("updated_at")
			->exists()
		) {
			return __422(__("Vous ne pouvez faire deux propositions de trajet pour une même activité"));
		}

		if ($user->reservations()->whereRelation('trajet', fn($builder) => $builder->where('activity_id', $request->input('activity')->id))->exists()) {
			return __422(__('Vous ne pouvez faire de proposition sur un trajet où vous avez déjà fait des demandes de réservations'));
		}

		try {

			$locationId = Location::firstOrCreate($request->input('address'), $request->input('coordinates'))->id;

			/**
			 * @var Trajet $trajet
			 * @var Box $box
			 */
			$trajet = Trajet::query()->create([
				'location_id' => $locationId,
				'departure_time' => $time,
				'places' => $request->input('places'),
				'type' => $request->enum('type', TypeTrajetEnum::class),
				'user_id' => auth()->id(),
				'activity_id' => $request->input('activity')->id,
				'church_id' => $request->input('activity')->church_id,
				'vehicle_id' => $request->input('vehicle')->id,
				'given_places' => 0,
				'created_at' => now(),
				'updated_at' => null
			]);

			$box = $trajet->box()->create([
				'activity_id' => $request->input('activity')->id,
				'public_key' => $request->input('boxPublicKey'),
				'private_encrypted_key' => $request->input('boxPrivateEncryptedKey'),
				'slug' => $request->input('boxSlug')
			]);

		} catch (Throwable $exception) {
			return __500($exception->getMessage());
		}

		return new TrajetResource($trajet->load('activity'));
	}

	public function end(string $slug): Response|TrajetResource
	{
		try {
			/**
			 * @var Trajet $trajet
			 */
			if (!$trajet = Trajet::query()->firstWhere('slug', $slug)) {
				return __404();
			}

			if ($trajet->status !== TripStatutEnum::STARTED) {
				return __422(__("Cette action n'est pas autorisée"));
			}

			$trajet->update([
				'ended_at' => now(),
				'status' => TripStatutEnum::ENDED
			]);

			RateTripInitiatorNotificationNotificationJob::dispatch(
				$trajet->participants()->with('user.deviceTokens')->get()->pluck('user'),
				$trajet->initiator
			);
		} catch (Throwable $throwable) {
			return __500($throwable->getMessage());
		}

		return new TrajetResource($trajet->load(['reservations.appliquant', 'activity', 'vehicle']));
	}

	public function update(Request $request, string $slug): Response|TrajetResource
	{

		/**
		 * @var Trajet $trip
		 */

		if (!$trip = $request->user()->trajets()->firstWhere("slug", $slug)) {
			return __404();
		}

		if (($validator = TrajetApiRequest::validate())->fails()) {
			return __422($validator->errors()->first());
		}

		try {
			$time = $request->str('departureDate')->substr(0, 16)->toDate('Y-m-d\TH:i');
		} catch (Throwable) {
			return __422(__("Le format de la date ou de l'heure de départ n'est pas correcte"));
		}

		$endDatetime = $request->input('activity')->end_datetime ?? $request->input('activity')->date->addDay()->setTime(0, 0);


		if ($request->enum('type', TypeTrajetEnum::class) === TypeTrajetEnum::RETURN && $time->isAfter($endDatetime->addHour()))
			return __422(
				__("La date de départ ne peut être après la fin de l'activité", ['date' => formatDatetimeBasedOnLocale($endDatetime)])
			);

		if ($time->isBefore(now()))
			return __422(__('La date de départ ne peut être une date passée'));

		if ($request->input('vehicle')->status !== VehicleValidationStatutEnum::ACCEPTED)
			return __422(__('Vous ne pouvez mettre à disposition un véhicule non validé'));

		/**
		 * @var User $user
		 */
		$user = auth()->user();

		if ($user->papers()->doesntExist()) {
			return __403(__("Vous ne pouvez faire de proposition de trajet tant que vous n'avez pas fournis au moins une pièce d'identité"));
		}

		if ($user->status !== UserValidationStatutEnum::ACCEPTED) {
			return __403(__("Vous ne pouvez faire de proposition de trajet tant que votre identité n'a pas encore été validée"));
		}

		if ($trip->status !== TripStatutEnum::PENDING) {
			return __422(__("Vous ne pouvez mettre à jour un trajet qui n'est plus d'actualité'"));
		}

		if (
			$user->reservations()->whereRelation('trajet', fn($builder) => $builder->where('activity_id', $request->input('activity')->id))->exists()
		) {
			return __422(__('Vous ne pouvez faire de proposition sur un trajet où avez déjà fait des demandes de réservations'));
		}

		//		try {

		$locationId = Location::firstOrCreate($request->input('address'), $request->input('coordinates'))->id;

		$trip->location_id = $locationId;
		$trip->departure_time = $time;
		$trip->places = $request->integer('places');
		$trip->type = $request->enum('type', TypeTrajetEnum::class);
		$trip->vehicle_id = $request->input('vehicle')->id;
		$trip->save();

		$trip = Trajet::query()->find($trip->id);

		NotifyParticipantsAboutTripUpdateJob::dispatch(
			$trip->initiator->getFullName(),
			$trip->load('participants.user.deviceTokens')->participants->pluck('user.deviceTokens')->flatten()->pluck('device_token')
		);

		/*} catch (Throwable $exception) {
			return __500($exception->getMessage());
		}*/

		return new TrajetResource($trip->load('activity', 'vehicle'));
	}

	public function destroy(string $slug): Response
	{
		/**
		 * @var Trajet $trajet
		 */
		if (!$trajet = Trajet::query()->firstWhere('slug', $slug)) {
			return __404();
		}

		// Si le trajet a déjà des réservations acceptées, on contraint l'utilisateur à annuler la réservation d'abord
		if ($trajet->reservations()->where('status', DemandeStatutEnum::ACCEPTED)->exists()) {
			if (!$trajet->getAttribute('updated_at')) {
				return __422(__("Cet trajet ne peut pas être supprimé s'il n'a été annulé."));
			}
		}

		$trajet->delete();
		return __200(__("Trajet supprimé avec succès"));
	}

	public function cancel(string $slug): Response|TrajetResource
	{
		/**
		 * @var Trajet $trajet
		 */
		if (!$trajet = Trajet::query()->firstWhere('slug', $slug)) {
			return __404();
		}

		if ($trajet->getAttribute('updated_at')) {
			return __422("Vous ne pouvez annuler un trajet déjà annulé");
		}


		if ($trajet->getAttribute('ended_at')) {
			return __422("Vous ne pouvez annuler un trajet déjà terminé");
		}

		$trajet->reservations()->update(['status' => DemandeStatutEnum::CANCELED]);

		$trajet->update([
			'updated_at' => now(),
			'status' => TripStatutEnum::CANCELED
		]);

		DeletingOrCancelingTripJob::dispatch($trajet);

		return __200(data: [
			'endedAt' => $trajet->getAttribute('ended_at') ? formatDatetimeBasedOnLocale($trajet->getAttribute('ended_at'), join: true) : '',
			'canceledAt' => formatDatetimeBasedOnLocale(now())
		], spread: false);
	}

	/**
	 * Enregistrement des notes données par l'initiateur aux passagers
	 * @param Request $request
	 * @param string $slug
	 * @return Response
	 */
	public function initiatorRate(Request $request, string $slug): Response
	{
		/**
		 * @var Trajet $trajet
		 */
		if (!$trajet = Trajet::query()->firstWhere('slug', $slug)) {
			return __404();
		}

		if (!$trajet->getAttribute('ended_at')) {
			return __422("Vous ne pouvez noter un trajet qui n'est pas encore terminé");
		}

		$evaluations = collect($request->input('evaluations'));

		$trajet->participants()->with('appliquant')->each(function (TrajetUser $reservation) use ($evaluations) {
			$item = $evaluations->where(function ($item) use ($reservation) {
				return $item['user'] === $reservation->appliquant->getAttribute('slug');
			});

			$item = $item->first();

			$reservation->update([
				'initiator_rate' => $item['rate'],
				'initiator_comment' => $item['comment']
			]);
		});

		$trajet->update(["rated" => true]);

		return __200("Note attribuée avec succès");
	}

	/**
	 * Enregistrement de la note donnée par le passager à l'initiateur
	 * @param Request $request
	 * @param string $slug
	 * @return Response
	 */
	public function appliquantRate(Request $request, string $slug): Response
	{
		/**
		 * @var Trajet $trajet
		 */
		if (!$trajet = Trajet::query()->firstWhere('slug', $slug)) {
			return __404();
		}

		if (!$trajet->getAttribute('ended_at')) {
			return __422("Vous ne pouvez noter un trajet qui n'est pas encore terminé");
		}

		$trajet->reservations()
			->where("status", DemandeStatutEnum::ACCEPTED)
			->firstWhere('user_id', auth()->id())->update([
				'appliquant_rate' => ($evaluation = $request->collect('evaluations')->first())['rate'],
				'appliquant_comment' => $evaluation['comment'],
			]);

		return __200();
	}

	public function launch(Trajet $trip): Response
	{
		$trip->update(['status' => TripStatutEnum::STARTED]);
		return __200(__("Trajet lancé avec succès", locale: $trip->initiator->locale->value));
	}

	public function hasTripInProgress(): AnonymousResourceCollection
	{
		/**
		 * @var User $user
		 */
		$user = auth()->user();

		// Point de vue initiateur
		$tripInProgress = $user->trajets()
			->with([
				'initiator',
				'reservations' => fn($query) => $query->where('status', DemandeStatutEnum::ACCEPTED)->with('appliquant'),
			])
			->orWhere('status', TripStatutEnum::STARTED)
			->orWhere(fn(Builder $builder) => $builder->whereNotNull('ended_at')->where('rated', false))
			->get();

		$tripInProgress->push(...$user->tripParticipations()
			->with('initiator')
			->whereIn('status', TripStatutEnum::only([1, 2]))
			->whereHas('reservations', function (Builder $builder) {
				$builder->where("user_id", auth()->id())
					->where('status', DemandeStatutEnum::ACCEPTED)
					->whereNull('appliquant_rate');
			})
			->get());

		return TrajetResource::collection($tripInProgress);
	}
}
