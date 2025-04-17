<?php

namespace App\Http\Resources;

use App\Models\Title;
use App\Traits\File\FileManagementTrait;
use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;
use OpenApi\Attributes as OA;

#[OA\Schema(
	schema: "UserResource",
	title: "Modèle d'utilisateur",
	description: "Modèle représentant un utilisateur dans l'application",
	properties: [
		new OA\Property(property: "slug", type: "string", example: "66d226221d1e1"),
		new OA\Property(property: "lastName", type: "string", example: "Dupont"),
		new OA\Property(property: "firstName", type: "string", example: "Jean"),
		new OA\Property(property: "email", type: "string", example: "jean.dupont@example.com"),
		new OA\Property(property: "phone", type: "string", example: "1234567890"),
		new OA\Property(property: "locale", type: "string", example: "Français"),
		new OA\Property(property: "deviceToken", type: "string", example: "some-device-token"),
		new OA\Property(property: "church", ref: "#/components/schemas/ChurchResource"),
		new OA\Property(property: "department", ref: "#/components/schemas/DepartmentResource"),
		new OA\Property(property: "impactFamily", ref: ImpactFamilyResource::class),
		new OA\Property(property: "idCard", type: "string", format: "url", example: "https://example.com/path/to/idcard.jpg"),
		new OA\Property(property: "token", type: "string", example: "auth-token"),
		new OA\Property(property: "notifications", type: "integer", example: "36"),
		new OA\Property(property: "canUpdateProfile", type: "boolean", example: true),
	],
	type: "object"
)]
class UserResource extends JsonResource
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
			'locale' => $this->resource->locale,
			'gender' => $this->resource->gender,
			'status' => $this->resource->status,
			'deviceToken' => $this->resource->device_token,
			'church' => new ChurchResource($this->whenLoaded('church')),
			'department' => new DepartmentResource($this->whenLoaded('department')),
			'impactFamily' => new ImpactFamilyResource($this->whenLoaded('impactFamily')),
			'papers' => PaperResource::collection($this->whenLoaded('papers')),
			'profil' => $this->getFileUrl($this->resource->getProfilePicture()),
			'token' => $this->resource->token,
			'notificationsCount' => 0,
//			'notificationsCount' => $this->resource->unreadNotifications()->count(),
			'canUpdateProfile' => $this->resource->can_update_profile,
			'role' => $this->resource->linkedAdminAccount?->role->translated(),
			'impactFamilyLeaded' => $this->resource->linkedAdminAccount?->administeredImpactFamily?->name,
			'departmentLeaded' => $this->resource->linkedAdminAccount?->administeredDepartment?->name,
			'titles' => $this->resource->linkedAdminAccount?->title_uuids ?
				Title::query()->whereIn("id", $this->resource->linkedAdminAccount?->title_uuids)->pluck("name") :
				null,
		];
	}
}
