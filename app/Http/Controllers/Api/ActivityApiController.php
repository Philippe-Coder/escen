<?php

namespace App\Http\Controllers\Api;

use App\Enums\ActivityStatusEnum;
use App\Enums\DemandeStatutEnum;
use App\Http\Controllers\Controller;
use App\Http\Resources\{ActivityResource, TrajetResource};
use App\Models\Activity;
use App\Models\Scopes\UserChurchDataOnly;
use Illuminate\Http\{Response};
use Illuminate\Http\Resources\Json\AnonymousResourceCollection;

class ActivityApiController extends Controller
{
	/**
	 * @OA\Get(
	 *     path="/api/activities",
	 *     tags={"Activities"},
	 *     summary="Récupérer la liste des activités de l'église de l'utilisateur",
	 *     @OA\Response(
	 *         response=200,
	 *         description="Liste des activités",
	 *         @OA\JsonContent(
	 *             type="array",
	 *             @OA\Items(ref="#/components/schemas/ActivityResource")
	 *         )
	 *     ),
	 *     @OA\Response(
	 *         response=401,
	 *         description="Unauthorized"
	 *     )
	 * )
	 */
	public function index(): AnonymousResourceCollection|Response|string
	{
		return ActivityResource::collection(Activity::query()
			->withoutGlobalScope(UserChurchDataOnly::class)
			->with('church')
			->with('activityables')
			->with('image')
//			->withCount('activeTrajets')
			->without('reservations')
			->whereDate('date', '>=', today())
			->whereDate('date', '<=', today()->addMonth())
			->where('status', ActivityStatusEnum::COMING)
			->orderBy('date')
			->whereNotNull('published_at')
			->whereNotNull('published_by')
			->get()
		);
	}

	/**
	 * @OA\Get(
	 *     path="/api/activities/{slug}",
	 *     tags={"Activities"},
	 *     summary="Obtenir une activité spécifique par son slug",
	 *     @OA\Parameter(
	 *         name="slug",
	 *         in="path",
	 *         required=true,
	 *         description="Slug de l'activité",
	 *         @OA\Schema(type="string")
	 *     ),
	 *     @OA\Response(
	 *         response=200,
	 *         description="Détails de l'activité",
	 *         @OA\JsonContent(ref="#/components/schemas/ActivityResource")
	 *     ),
	 *     @OA\Response(
	 *         response=404,
	 *         description="Activité pas trouvé"
	 *     )
	 * )
	 */


	/**
	 * À la base, cette route retourne une activité avec les propositions de trajets faites pour elle
	 * @param string $slug
	 * @return Response|ActivityResource|AnonymousResourceCollection
	 */
	public function get(string $slug): ActivityResource|Response|AnonymousResourceCollection
	{
		/**
		 * Vu que les deux routes se superposent, je redirige sur l'autre si elle qui est sollicitée
		 */
		if ($slug === "with-reservations") {
			return $this->withReservations();
		}
		/**
		 * @var Activity $activity
		 */
		if (!$activity = Activity::query()
			->withoutGlobalScope(UserChurchDataOnly::class)
			->firstWhere('slug', $slug)) {
			return __404();
		}

		return TrajetResource::collection($activity
			->trajets()
			->withoutGlobalScope(UserChurchDataOnly::class)
			->with('initiator')
			->with('vehicle')
			->with('activity')
			->with('reservations.appliquant')
			->whereNull('ended_at')
			->whereNull('updated_at')
			->whereRaw(['$expr' => ['$gt' => ['$places', '$given_places']]]) // Ne pas afficher les trajets déjà pleins
			->get()
		);
	}

	/**
	 * @OA\Get(
	 *     path="/api/activities/with-reservations",
	 *     tags={"Activities"},
	 *     summary="Liste des activités pour lesquelles des réservations ont été adressées à l'utilisateur",
	 *     @OA\Response(
	 *         response=200,
	 *         description="Détails de l'activité",
	 *         @OA\JsonContent(ref="#/components/schemas/ActivityResource")
	 *     ),
	 *     @OA\Response(
	 *         response=500,
	 *         description="Activité pas trouvé"
	 *     )
	 * )
	 */
	public function withReservations(): AnonymousResourceCollection
	{
		$callback = fn($builder) => $builder->whereRelation('trajet.initiator', 'id', auth()->id())->where('status', DemandeStatutEnum::PENDING);

		$activities = Activity::query()
			->with(['reservations' => ['appliquant']])
			->with('reservations', $callback)
			->with('church')
//			->withCount(['reservations' => $callback])
//			->withCount('activeTrajets')
			->whereHas('trajets', function ($builder) {
				return $builder->where('user_id', auth()->id());
			})
			->whereHas('reservations', function ($builder) {
				return $builder->where('status', DemandeStatutEnum::PENDING);
			})
			->where('status', ActivityStatusEnum::COMING)
			->whereNotNull('published_at')
			->whereNotNull('published_by')
			->get();

		return ActivityResource::collection($activities);
	}
}
