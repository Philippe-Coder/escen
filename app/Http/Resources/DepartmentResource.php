<?php

namespace App\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;
use OpenApi\Annotations as OA;

/**
 * @OA\Schema(
 *   schema="DepartmentResource",
 *   title="Modèle d'un édépartement",
 *   type="object",
 *   @OA\Property(property="id", type="integer", example="1"),
 *   @OA\Property(property="name", type="string", example="Impact Sans Frontière"),
 * )
 */
class DepartmentResource extends JsonResource
{

	public function toArray(Request $request): array
	{
		return [
			'id' => $this->resource->id,
			'name' => $this->resource->name
		];
	}
}
