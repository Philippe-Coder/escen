<?php

namespace App\Http\Resources;

use App\Traits\File\FileManagementTrait;
use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

/**
 * @OA\Schema(
 *     schema="ImageResource",
 *     title="Modèle d'une image",
 *     description="Modèle représentant une image dans l'application",
 *     type="object",
 *     @OA\Property( property="url", type="string", example="https://example.com/images/photo.jpg"),
 *     @OA\Property( property="type", type="string", example="PERMIS" ),
 * )
 */
class ImageResource extends JsonResource
{

	use FileManagementTrait;

	public function toArray(Request $request): array
	{
		return [
			'url' => $this->getFileUrl($this->resource->image_path),
			'type' => $this->resource->type?->translated() ?? "--",
		];
	}
}
