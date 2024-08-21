<?php

namespace App\Http\Controllers\Api;

use App\Enums\TypeTrajetEnum;
use App\Http\Controllers\Controller;
use App\Http\Requests\Api\TrajetApiRequest;
use App\Http\Resources\TrajetResource;
use App\Models\Trajet;
use OpenApi\Annotations as OA;
use Illuminate\Http\{Request, Response};
use Throwable;

class TrajetApiController extends Controller
{
  /**
     * @OA\Post(
     *     path="/api/trajets",
     *     tags={"Trajets"},
     *     summary="Enregistre une proposition de trajet",
     *     description="Enregistre une nouvelle proposition de trajet avec les détails fournis.",
     *     @OA\RequestBody(
     *         required=true,
     *         @OA\MediaType(
     *             mediaType="application/json",
     *             @OA\Schema(
     *                 type="object",
     *                 @OA\Property(property="departure", type="string", example="Agoè"),
     *                 @OA\Property(property="departureTime", type="string", format="date-time", example="2024-08-25T14:30:00Z"),
     *                 @OA\Property(property="places", type="integer", example=4),
     *                 @OA\Property(property="type", type="string", enum={"Aller", "Retour", "Aller-retour"}, example="Aller"),
     *                 @OA\Property(property="activityId", type="integer", example=1)
     *             )
     *         )
     *     ),
     *     @OA\Response(
     *         response=201,
     *         description="Trajet créé avec succès",
     *         @OA\JsonContent(ref="#/components/schemas/TrajetResource")
     *     ),
     *     @OA\Response(
     *         response=422,
     *         description="Erreur de validation",
     *         @OA\JsonContent(
     *             @OA\Property(property="error", type="string", example="Validation failed.")
     *         )
     *     ),
     *     @OA\Response(
     *         response=500,
     *         description="Erreur serveur",
     *         @OA\JsonContent(
     *             @OA\Property(property="error", type="string", example="Internal server error.")
     *         )
     *     )
     * )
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
			$trajet = Trajet::query()->create([
				'departure' => $request->input('departure'),
				'departure_time' => $request->input('departureTime'),
				'places' => $request->input('places'),
				'type' => $request->enum('type', TypeTrajetEnum::class),
				'user_id' => auth()->id(),
				'activity_id' => $request->input('activity')->id,
				'church_id' => $request->input('activity')->church_id,
				'vehicle_id' => $request->input('vehicleId')
			]);
		} catch (Throwable $exception) {
			return __500($exception->getMessage());
		}

		return new TrajetResource($trajet->load('activity'));
	}
  
	/**
 * @OA\Get(
 *     path="/api/trajets/{slug}",
 *     tags={"Trajets"},
 *     summary="Récupère un trajet avec son activité",
 *     description="Récupère les détails d'un trajet spécifique basé sur son slug. Cette méthode peut être utilisée pour afficher les détails d'un trajet particulier.",
 *     @OA\Parameter(
 *         name="slug",
 *         in="path",
 *         required=true,
 *         description="Slug unique du trajet à récupérer",
 *         @OA\Schema(type="string")
 *     ),
 *     @OA\Response(
 *         response=200,
 *         description="Trajet récupéré avec succès",
 *         @OA\JsonContent(ref="#/components/schemas/TrajetResource")
 *     ),
 *     @OA\Response(
 *         response=404,
 *         description="Trajet non trouvé",
 *         @OA\JsonContent(
 *             @OA\Property(property="error", type="string", example="Trajet not found.")
 *         )
 *     )
 * )
 */


	/**
	 * Récupération d'un trajet avec son activité
	 * @param string $slug
	 * @return Response|TrajetResource
	 */
	public function get(string $slug): Response|TrajetResource
	{
		if (!$trajet = Trajet::query()->firstWhere('slug', $slug)) {
			return __404();
		}

		return new TrajetResource($trajet->load('activity', 'vehicle'));
	}
}
