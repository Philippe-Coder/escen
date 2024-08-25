<?php

namespace App\Http\Resources;

use App\Enums\LocaleEnum;
use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;
use OpenApi\Annotations as OA;

/**
 * @OA\Schema(
 *     schema="TrajetUserResource",
 *     title="Modèle d'une demande de réservation de trajet",
 *     type="object",
 *     @OA\Property( property="name", type="string", example="Réservation pour le trajet de l'église"),
 *     @OA\Property( property="activity", type="array", @OA\Items(ref="#/components/schemas/ActivityResource")),
 *     @OA\Property( property="status", type="string", example="PENDING"),
 *     @OA\Property( property="places", type="integer", example=3),
 *     @OA\Property( property="image", type="array", @OA\Items(ref="#/components/schemas/ImageResource")),
 * )
 */
class TrajetUserResource extends JsonResource
{
	public function toArray(Request $request): array
	{
		return [
			'slug' => $this->resource->slug,
			'activity' => ActivityResource::collection($this->whenLoaded('activity')),
			'status' => $this->resource->status->translated(LocaleEnum::tryFromAppLocale($request->getLocale())),
			'places' => $this->resource->asked_places,
			'date' => formatDateBasedOnLocale($this->resource->created_at),
			'time' => $this->resource->created_at->format('H:i'),
			'giver' => new UserResource($this->whenLoaded('giver', $this->resource->getGiver())),
			'vehicle' => new VehicleResource($this->whenLoaded('vehicle')),
			'trajet' => new TrajetResource($this->whenLoaded('trajet')),
			'author' => new UserResource($this->whenLoaded('user')),
			'appliquant' => new UserMiniResource($this->whenLoaded('appliquant'))
		];
	}

}
