<?php

namespace App\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;
use OpenApi\Attributes as OA;

#[OA\Schema(
	schema: 'BoxResource',
	properties: [
		new OA\Property(property: 'slug', type: 'string', example: 'box-uuid-1234'),
		new OA\Property(property: 'enabled', type: 'boolean', example: true),
		new OA\Property(property: 'trajet', ref: '#/components/schemas/TrajetResource'),
		new OA\Property(property: 'activity', ref: '#/components/schemas/ActivityResource'),
		new OA\Property(
			property: 'messages',
			type: 'array',
			items: new OA\Items(ref: '#/components/schemas/MessageResource')
		),
		new OA\Property(property: 'boxUser', ref: '#/components/schemas/BoxUserResource'),
		new OA\Property(
			property: 'users',
			type: 'array',
			items: new OA\Items(ref: '#/components/schemas/UserMiniResource')
		),
	],
	type: 'object'
)]
class BoxResource extends JsonResource
{

	public function toArray(Request $request): array
	{
		$loadTargets = false;

		if (is_array($this->resource)) {
			$loadTargets = $this->resource['loadTargets'];
			$this->resource = $this->resource['data'];
		}

		return [
			'slug' => $this->resource->id,
			'enabled' => $this->resource->enabled,
			'trajet' => new TrajetResource($this->resource->trajet),
			'activity' => new ActivityResource($this->resource->activity),
			'messages' => $this->when(
				$this->resource->messages->isNotEmpty(),
				MessageResource::collection(
					$loadTargets ? $this->resource->messages->each(fn($message) => $message->loadTarget = true) : $this->resource->messages
				),
				[]
			),
			'boxUser' => new BoxUserResource($this->resource->boxUsers?->first()),
			'users' => UserMiniResource::collection($this->whenLoaded(
				'users',
				$this->resource->users,
				[]
			)),
			'privateEncryptedKey' => $this->resource->private_encrypted_key,
			'publicKey' => $this->resource->public_key,
			'usersPrivateKey' => BoxUserEncryptionKeyData::collection($this->resource->boxUsers()->select([
				'user_encrypted_private_key',
				'iv',
				'encrypted_aes_key'
			])->get()),
		];
	}
}
