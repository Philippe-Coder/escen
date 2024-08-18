<?php

namespace App\Http\Resources;

use App\Traits\File\FileManagementTrait;
use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class ImageResource extends JsonResource
{

	use FileManagementTrait;

	public function toArray(Request $request): array
	{
		return [
			'url' => $this->getFileUrl($this->resource->image_path),
			'type' => $this->resource->type->camelLowerName(),
		];
	}
}
