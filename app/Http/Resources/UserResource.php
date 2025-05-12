<?php

namespace App\Http\Resources;

use App\Models\Title;
use App\Traits\File\FileManagementTrait;
use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;
use OpenApi\Attributes as OA;

#[OA\Schema(
	schema: 'UserResource',
	title: "Modèle d'utilisateur",
	description: "Modèle représentant un utilisateur dans l'application",
	properties: [
		new OA\Property(property: 'slug', description: 'Unique slug for the user', type: 'string', example: '66d226221d1e1'),
		new OA\Property(property: 'lastName', description: "User's last name", type: 'string', example: 'Dupont'),
		new OA\Property(property: 'firstName', description: "User's first name", type: 'string', example: 'Jean'),
		new OA\Property(property: 'email', description: "User's email", type: 'string', format: 'email', example: 'jean.dupont@example.com'),
		new OA\Property(property: 'phone', description: "User's phone number", type: 'string', example: '1234567890'),
		new OA\Property(property: 'locale', description: "User's locale", type: 'string', example: 'Français'),
		new OA\Property(property: 'gender', description: "User's gender", type: 'string', example: 'Masculin/Féminin'),
		new OA\Property(property: 'status', description: "User's validation status", type: 'string', example: 'PENDING'),
		new OA\Property(property: 'deviceToken', description: 'Device token for notifications', type: 'string', example: 'some-device-token'),
		new OA\Property(property: 'church', ref: '#/components/schemas/ChurchResource', description: "User's associated church"),
		new OA\Property(property: 'department', ref: '#/components/schemas/DepartmentResource', description: "User's associated department"),
		new OA\Property(property: 'impactFamily', ref: '#/components/schemas/ImpactFamilyResource', description: "User's associated impact family"),
		new OA\Property(property: 'papers', description: "User's associated papers", type: 'array', items: new OA\Items(ref: '#/components/schemas/PaperResource')),
		new OA\Property(property: 'profil', description: "URL of the user's profile picture", type: 'string', format: 'url', example: 'https://example.com/path/to/profile.jpg'),
		new OA\Property(property: 'token', description: 'Authentication token', type: 'string', example: 'auth-token'),
		new OA\Property(property: 'notificationsCount', description: 'Number of unread notifications', type: 'integer', example: 0),
		new OA\Property(property: 'canUpdateProfile', description: 'Whether the user can update their profile', type: 'boolean', example: true),
		new OA\Property(property: 'role', description: 'Translated role of the linked admin account', type: 'string', example: 'Administrateur', nullable: true),
		new OA\Property(property: 'impactFamilyLeaded', description: 'Name of the impact family administered by the user', type: 'string', example: 'Family Alpha', nullable: true),
		new OA\Property(property: 'departmentLeaded', description: 'Name of the department administered by the user', type: 'string', example: 'Department Beta', nullable: true),
		new OA\Property(property: 'titles', description: 'List of titles associated with the linked admin account', type: 'array', items: new OA\Items(type: 'string', example: 'Manager'), nullable: true),
		new OA\Property(property: 'rateSumAsInitiator', description: 'Sum of initiator scores', type: 'double', example: 0),
		new OA\Property(property: 'rateCountAsInitiator', description: 'Count of initiator scores', type: 'double', example: 0),
		new OA\Property(property: 'rateSumAsAppliquant', description: 'Sum of appliquant scores', type: 'double', example: 0),
		new OA\Property(property: 'rateCountAsAppliquant', description: 'Count of appliquant scores', type: 'double', example: 0),
		new OA\Property(property: 'privateEncryptedKey', description: 'Encrypted private key for message encryption', type: 'string', example: 'encrypted-private-key'),
		new OA\Property(property: 'publicKey', description: 'Public key for message encryption', type: 'string', example: 'public-key'),
	],
	type: 'object'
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
			// 'notificationsCount' => $this->resource->unreadNotifications()->count(),
			'canUpdateProfile' => $this->resource->can_update_profile,
			'role' => $this->resource->linkedAdminAccount?->role->translated(),
			'impactFamilyLeaded' => $this->resource->linkedAdminAccount?->administeredImpactFamily?->name,
			'departmentLeaded' => $this->resource->linkedAdminAccount?->administeredDepartment?->name,
			'titles' => $this->resource->linkedAdminAccount?->title_uuids ?
				Title::query()->whereIn('id', $this->resource->linkedAdminAccount?->title_uuids)->pluck('name') :
				null,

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