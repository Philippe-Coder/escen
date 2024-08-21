<?php

namespace App\Http\Controllers\Api;

use App\Enums\DemandeStatutEnum;
use App\Http\Controllers\Controller;
use App\Http\Requests\Api\Trips\TrajetUserApiRequest;
use App\Http\Requests\Api\Trips\TrajetUserApiUpdateRequest;
use App\Http\Resources\TrajetUserResource;
use App\Models\TrajetUser;
use App\Notifications\Trips\TripIntegrationRequestNotification;
use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\AnonymousResourceCollection;
use Illuminate\Http\Response;
use OpenApi\Annotations as OA;
use Throwable;

class TrajetUserApiController extends Controller
{

	public function index(): AnonymousResourceCollection
	{
		return TrajetUserResource::collection(request()->user()->reservations()->orderByDesc('created_at')->get());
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

		try {
			/**
			 * @var TrajetUser $trajetUser
			 */
			$trajetUser = TrajetUser::query()->create([
				'user_id' => auth()->id(),
				'trajet_id' => $request->input('trajet')->id,
				'asked_places' => $request->input('places'),
				'status' => DemandeStatutEnum::PENDING
			]);

//			($giver = $trajetUser->getGiver())->notify(new TripIntegrationRequestNotification($giver->locale));

		} catch (Throwable $exception) {
			return __500($exception->getMessage());
		}
		return new TrajetUserResource($trajetUser);
	}

	public function update(Request $request, string $slug): Response|TrajetUserResource
	{
//		dd($request->all());
//		if (($validator = TrajetUserApiUpdateRequest::validate())->fails()) {
//			return __422($validator->errors()->first());
//		}

		dd($request->all());
		// Todo charger les données du formulaire et notifier l'utilisateur
		/**
		 * @var TrajetUser $trajetUser
		 */
		if ($trajetUser = TrajetUser::query()->firstWhere('slug', $slug)) {
			return __404();
		}

		try {

			($giver = $trajetUser->getGiver())->notify(new TripIntegrationRequestNotification($giver->locale));

		} catch (Throwable $exception) {
			return __500($exception->getMessage());
		}
		return new TrajetUserResource($trajetUser);
	}
}
