<?php

namespace App\Http\Resources;

use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;
use OpenApi\Attributes as OA;

#[OA\Schema(
	schema: 'MessageResource',
	properties: [
		new OA\Property(
			property: 'slug',
			type: 'string',
			example: 'msg-123456'
		),
		new OA\Property(
			property: 'content',
			type: 'string',
			example: 'Bonjour, est-ce que tu viens au trajet ?'
		),
		new OA\Property(
			property: 'createdAt',
			type: 'string',
			example: 'Il y a 2 heures'
		),
		new OA\Property(
			property: 'date',
			type: 'string',
			format: 'date-time',
			example: '2025-05-06T13:20:00'
		),
		new OA\Property(
			property: 'author',
			ref: '#/components/schemas/UserMiniResource'
		),
		new OA\Property(
			property: 'isMine',
			type: 'boolean',
			example: true
		),
		new OA\Property(
			property: 'isSent',
			type: 'boolean',
			example: true
		),
		new OA\Property(
			property: 'identifier',
			type: 'string',
			example: 'local-abc123'
		),
		new OA\Property(
			property: 'target',
			type: 'string',
			example: 'msg-789',
			nullable: true
		),
	],
	type: 'object'
)]
class MessageResource extends JsonResource
{

	public function toArray(Request $request): array
	{
		return [
			'slug' => $this->resource->id,
			'content' => $this->resource->content,
			'createdAt' => $this->formatDateBasedOnInterval($this->resource->created_at),
			'date' => formatDateForApi($this->resource->created_at),
			'author' => new UserMiniResource($this->resource->author),
			'isMine' => $this->resource->user_id === auth()->id(),
			'isSent' => true,
			'identifier' => $this->resource->identifier,
			'target' => $this->resource->target_id ?? ''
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
