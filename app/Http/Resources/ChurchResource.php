<?php

namespace App\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

/**
 * @OA\Schema(
 *   schema="ChurchResource",
 *   title="Modèle d'une église",
 *   type="object",
 *   @OA\Property(property="id", type="integer", example="1"),
 *   @OA\Property(property="name", type="string", example="ICC hountigomé"),
 *   @OA\Property(property="departments", type="array", @OA\Items(ref="#/components/schemas/DepartmentResource"))
 * )
 */
class ChurchResource extends JsonResource
{

	public function toArray(Request $request): array
	{
		return [
			'slug' => $this->resource->slug,
			'name' => $this->resource->name,
			'departments' => DepartmentResource::collection($this->whenLoaded('departments')),
			'impactFamilies' => ImpactFamilyResource::collection($this->whenLoaded('impactFamilies')),
		];
	}
}
