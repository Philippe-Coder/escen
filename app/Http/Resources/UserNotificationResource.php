<?php

namespace App\Http\Resources;

use App\Mappers\NotificationDataMapper;
use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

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
