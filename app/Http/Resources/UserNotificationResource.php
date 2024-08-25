<?php

namespace App\Http\Resources;

use App\Mappers\NotificationDataMapper;
use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;
use OpenApi\Annotations as OA;

/**
 * @OA\Schema(
 *     schema="UserNotificationResource",
 *     title="Modèle de  notifications des utilisateurs",
 *     type="object",
 *     @OA\Property( property="title",type="string", example="Nouvelle activité prévue"),
 *     @OA\Property( property="content", type="string", example="Vous avez une nouvelle activité planifiée pour demain."),
 *     @OA\Property(  property="createdAt", type="string", format="date-time", example="2024-08-20T14:30:00Z"),
 *     @OA\Property( property="slug", type="string",  example="notification-slug")
 * )
 */

class UserNotificationResource extends JsonResource
{
	public function toArray(Request $request): array
	{
		$data = new NotificationDataMapper($this->resource->data);
		return [
			'title' => $data->title,
			'content' => $data->content,
			'createdAt' => formatDateForApi($this->resource->created_at),
			'slug' => $this->resource->slug
		];
	}
}
