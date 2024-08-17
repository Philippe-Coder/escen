<?php

namespace App\Http\Resources;

use App\Traits\File\FileManagementTrait;
use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class UserResource extends JsonResource
{
	use FileManagementTrait;

	public function toArray(Request $request): array
	{
		return [
			'lastName' => $this->resource->lastname,
			'firstName' => $this->resource->firstname,
			'email' => $this->resource->email,
			'phone' => $this->resource->phone,
			'locale' => $this->resource->locale,
			'deviceToken' => $this->resource->device_token,
			'church' => new ChurchResource($this->whenLoaded('church')),
			'department' => new DepartmentResource($this->whenLoaded('department')),
			'idCard' => $this->getFileUrl($this->resource->getIdCardImage() ?? ''),
			'token' => $this->resource->token,
		];
	}
}
