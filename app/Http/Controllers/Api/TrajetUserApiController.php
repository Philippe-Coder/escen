<?php

namespace App\Http\Controllers\Api;

use App\Enums\DemandeStatutEnum;
use App\Http\Controllers\Controller;
use App\Http\Requests\Api\TrajetUserApiRequest;
use App\Http\Requests\TrajetUserRequest;
use App\Http\Resources\TrajetUserResource;
use App\Models\TrajetUser;
use GuzzleHttp\Psr7\Response;
use Illuminate\Http\Request;
use Throwable;

class TrajetUserApiController extends Controller
{
    /**
 * @OA\Post(
 *     path="/api/trajetUsers",
 *     tags={"Trajets Utilisateurs"},
 *     summary="Enregistre une demande de réservation pour un trajet",
 *     description="Permet à un utilisateur de faire une demande de réservation pour un trajet spécifique.",
 *     @OA\RequestBody(
 *         required=true,
 *         @OA\MediaType(
 *             mediaType="application/json",
 *             @OA\Schema(
 *                 type="object",
 *                 @OA\Property(property="trajetId", type="integer", example=1, description="ID du trajet pour la réservation")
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
       setAppLocale();
       if (($validator = TrajetUserApiRequest::validate())->fails()) {
        return __422($validator->errors()->first());
       }

       try {

        $trajetUser = TrajetUser::query()->create([
            'user_id' => auth()->id(),
            'trajet_id' => $request->input('trajetId'),
            'status' => DemandeStatutEnum::PENDING
        ]);
    } catch (Throwable $exception) {
        return __500($exception->getMessage());
    }
    return new TrajetUserResource($trajetUser);
    }
}
