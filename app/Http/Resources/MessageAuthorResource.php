<?php

namespace App\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class MessageAuthorResource extends JsonResource
{

	public function toArray(Request $request): array
	{
		return [
			'fullName' => $this->resource->getFullName(),
			'phone' => $this->resource->phone,
			'picture' => $this->resource->profilePicture
		];
	}
}
