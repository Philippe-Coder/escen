<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Resources\ActivityResource;
use App\Models\Activity;
use App\Models\Scopes\UserChurchDataOnly;
use Illuminate\Http\{Response};
use Illuminate\Http\Resources\Json\AnonymousResourceCollection;
use OpenApi\Annotations as OA;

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
	public function index(): AnonymousResourceCollection
	{
		return ActivityResource::collection(Activity::query()->with('church')->orderByDesc('date')->get());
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
	public function get(string $slug): Response|ActivityResource|AnonymousResourceCollection
	{
		/**
		 * Vu que les deux routes se superposent, je redirige sur l'autre si elle qui est sollicitée
		 */
		if ($slug === "with-reservations") {
			return $this->withReservations();
		}

		if (!$activity = Activity::query()->firstWhere('slug', $slug)) {
			return __404();
		}

		return new ActivityResource($activity->load('trajets'));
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
		$activities = (Activity::query()
//			->withoutGlobalScope(UserChurchDataOnly::class)
			->whereHas('reservations')
			->with(
				'reservations',
				fn($builder) => $builder->whereRelation('trajet', 'user_id', auth()->id())
			)
			->with('reservations.appliquant')
			->withCount('reservations')->get());

		return ActivityResource::collection($activities);
	}
}
