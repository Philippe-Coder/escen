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
 *     @OA\Property(property="slug", type="string", description="Identifiant unique du véhicule", example="642sdf42xs4d"),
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
			'slug' => $this->resource->slug,
			'brand' => $this->resource->brand,
			'model' => $this->resource->model,
			'user' => new UserResource($this->whenLoaded('user')),
			'immatriculation' => $this->resource->immatriculation,
			'color' => $this->resource->color,
			'type' => $this->resource->type->value,
			'places' => $this->resource->places,
			'status' => $this->resource->status->translated(),
			'image' => new ImageResource($this->whenLoaded('image')),
			'createdAt' => formatDateForApi($this->resource->created_at),
			'papers' => PaperResource::collection($this->whenLoaded('papers')),
			'company' => new InsuranceCompanyResource($this->resource->company)
		];
	}
}
