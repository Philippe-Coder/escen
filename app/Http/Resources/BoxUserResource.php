<?php

namespace App\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;
use OpenApi\Attributes as OA;

#[OA\Schema(
	schema: 'BoxUserResource',
	properties: [
		new OA\Property(
			property: 'slug',
			type: 'string',
			example: 'busr-843750c1'
		),
		new OA\Property(
			property: 'unreadMessagesCount',
			type: 'integer',
			example: 3
		),
	],
	type: 'object'
)]
class BoxUserResource extends JsonResource
{

	public function toArray(Request $request): array
	{
		return [
			'slug' => $this->resource->id,
			'unreadMessagesCount' => $this->resource->unread_messages_count,
		];
	}
}
