<?php

namespace App\Http\Resources;

use App\Traits\File\FileManagementTrait;
use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;
use OpenApi\Annotations as OA;

/**
 * @OA\Schema(
 *     schema="UserResource",
 *     title="Modèle d'utilisateur",
 *     description="Model représentant un utilisateur dans l'application",
 *     type="object",
 *     @OA\Property(property="lastName", type="string", example="Dupont"),
 *     @OA\Property(property="firstName", type="string", example="Jean"),
 *     @OA\Property(property="email", type="string", example="jean.dupont@example.com"),
 *     @OA\Property(property="phone", type="string", example="1234567890"),
 *     @OA\Property(property="locale", type="string", example="fr"),
 *     @OA\Property(property="deviceToken", type="string", example="some-device-token"),
 *     @OA\Property(property="church", ref="#/components/schemas/ChurchResource"),
 *     @OA\Property(property="department", ref="#/components/schemas/DepartmentResource"),
 *     @OA\Property(property="idCard", type="string", format="url", example="https://example.com/path/to/idcard.jpg"),
 *     @OA\Property(property="token", type="string", example="auth-token")
 * )
 */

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
