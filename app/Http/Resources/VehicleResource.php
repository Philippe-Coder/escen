<?php

namespace App\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

/**
 * @OA\Schema(
 *     schema="VehicleResource",
 *     type="object",
 *     title="Vehicle Resource",
 *     description="Resource représentant un véhicule avec ses informations détaillées",
 *     @OA\Property(property="id", type="integer", description="Identifiant unique du véhicule", example=1),
 *     @OA\Property(property="brand", type="string", description="Marque du véhicule", example="Toyota"),
 *     @OA\Property(property="model", type="string", description="Modèle du véhicule", example="Corolla"),
 *     @OA\Property(property="immatriculation", type="string", description="Numéro d'immatriculation du véhicule", example="AB-123-CD"),
 *     @OA\Property(property="color", type="string", description="Couleur du véhicule", example="Noir"),
 *     @OA\Property(property="user", ref="#/components/schemas/UserResource"),
 *     @OA\Property(property="images", type="array", @OA\Items(ref="#/components/schemas/ImageResource")),
 *     @OA\Property(property="createdAt", type="string", format="date-time", description="Date de création du véhicule", example="2024-08-21T14:30:00Z")
 * )
 */

class VehicleResource extends JsonResource
{

	public function toArray(Request $request): array
	{
		return [
			'id' => $this->resource->id,
			'brand' => $this->resource->brand,
			'model' => $this->resource->model,
			'user' => new UserResource($this->whenLoaded('user')),
			'immatriculation' => $this->resource->immatriculation,
			'color' => $this->resource->color,
			'images' => ImageResource::collection($this->whenLoaded('images')),
			'createdAt' => formatDateForApi($this->resource->created_at),
		];
	}
}
