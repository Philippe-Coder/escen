<?php

namespace App\Http\Resources;

use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class MessageResource extends JsonResource
{

	public function toArray(Request $request): array
	{
		return [
			'slug' => $this->resource->uuid,
			'content' => $this->resource->content,
			'createdAt' => $this->formatDateBasedOnInterval($this->resource->created_at),
			'date' => formatDateForApi($this->resource->created_at),
			'author' => new UserMiniResource($this->resource->author),
			'isMine' => $this->resource->user_id === auth()->id(),
			'isSent' => true,
			'identifier' => $this->resource->identifier,
			'target' => $this->resource->target_uuid ?? ''
		];
	}

	public static function formatDateBasedOnInterval(Carbon $dateTime): string
	{
		$string = formatTimeBasedOnLocale($dateTime);
		if ($dateTime->isToday())
			return $string;
		if ($dateTime->isYesterday())
			$string = __("Hier") . ', ' . $string;
		else
			$string = formatDateBasedOnLocale($dateTime) . ', ' . $string;

		return $string;
	}
}
