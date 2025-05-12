<?php

namespace App\Http\Resources;

use App\Traits\File\FileManagementTrait;
use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;
use OpenApi\Attributes as OA;

#[OA\Schema(
	schema: "UserMiniResource",
	title: "Modèle d'utilisateur",
	description: "Modèle représentant un utilisateur dans l'application",
	properties: [
		new OA\Property(property: "lastName", type: "string", example: "Dupont"),
		new OA\Property(property: "firstName", type: "string", example: "Jean"),
		new OA\Property(property: "email", type: "string", example: "jean.dupont@example.com"),
		new OA\Property(property: "phone", type: "string", example: "1234567890"),
		new OA\Property(property: "locale", type: "string", example: "fr"),
		new OA\Property(property: "deviceToken", type: "string", example: "some-device-token"),
		new OA\Property(property: "church", ref: "#/components/schemas/ChurchResource"),
		new OA\Property(property: "department", ref: "#/components/schemas/DepartmentResource"),
		new OA\Property(property: "idCard", type: "string", format: "url", example: "https://example.com/path/to/idcard.jpg"),
		new OA\Property(property: "token", type: "string", example: "auth-token"),
		new OA\Property(property: "rateSumAsInitiator", type: "double", example: 0),
		new OA\Property(property: "rateCountAsInitiator", type: "double", example: 0),
		new OA\Property(property: "rateSumAsAppliquant", type: "double", example: 0),
		new OA\Property(property: "rateCountAsAppliquant", type: "double", example: 0),
		new OA\Property(property: "privateEncryptedKey", type: "string", example: "encrypted-private-key"),
		new OA\Property(property: "publicKey", type: "string", example: "public-key")
	],
	type: "object"
)]
class UserMiniResource extends JsonResource
{
	use FileManagementTrait;

	public function toArray(Request $request): array
	{
		return [
			'slug' => $this->resource->slug,
			'lastName' => $this->resource->lastname,
			'firstName' => $this->resource->firstname,
			'email' => $this->resource->email,
			'phone' => $this->resource->phone,
			'gender' => $this->resource->gender,
			'church' => $this->resource->church->name,
			'profile' => $this->getFileUrl($this->resource->getProfilePicture()),
			'reservations' => TrajetUserResource::collection($this->whenLoaded('reservations')),

			// Section des notes
			'rateSumAsInitiator' => $this->resource->initiator_score_sum,
			'rateCountAsInitiator' => $this->resource->initiator_score_count,
			'rateSumAsAppliquant' => $this->resource->appliquant_score_sum,
			'rateCountAsAppliquant' => $this->resource->appliquant_score_count,

			// Section des clés pour le chiffrage des messages
			'privateEncryptedKey' => $this->resource->private_encrypted_key,
			'publicKey' => $this->resource->public_key
		];
	}
}
