<?php

namespace App\Http\Resources;

use App\Models\Activity;
use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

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
           'name' => $this->resource->name,
           'activity'=> ActivityResource::collection($this->whenLoaded('activity')),
           'status'=> $this->resource->status,
           'places' => $this->resource->places,
           'image' => ImageResource::collection($this->whenLoaded('image'))
        ];
    }

}
