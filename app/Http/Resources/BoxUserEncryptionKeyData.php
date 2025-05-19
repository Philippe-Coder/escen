<?php

namespace App\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class BoxUserEncryptionKeyData extends JsonResource
{
	public function toArray(Request $request): array
	{
		return [
			'userEncryptedPrivateKey' => $this->resource->user_encrypted_private_key,
			'iv' => $this->resource->iv,
			'encryptedAesKey' => $this->resource->encrypted_aes_key
		];
	}
}
