<?php

namespace App\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class UserResource extends JsonResource
{

	public function toArray(Request $request): array
	{
		return [
			'lastName' => $this->resource->lastname,
			'firstName' => $this->resource->firstname,
			'email' => $this->resource->email,
			'phone' => $this->resource->phone,
			'church' => new ChurchResource($this->whenLoaded('church')),
			'locale' => $this->resource->locale,
			'department' => new DepartmentResource($this->whenLoaded('department')),
			'idCard' => $this->resource->getIdCardImage(),
			'token' => $this->resource->token
		];
	}
}
