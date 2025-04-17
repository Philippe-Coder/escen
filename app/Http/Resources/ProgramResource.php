<?php

namespace App\Http\Resources;

use App\Enums\DayEnum;
use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

/**
 * @OA\Schema(
 *     schema="ProgramResource",
 *     title="Modèle d'un programme",
 *     type="object",
 *     @OA\Property(
 *         property="name",
 *         type="string",
 *         example="Youth Program"
 *     ),
 *     @OA\Property(
 *         property="theme",
 *         type="string",
 *         example="Community Engagement"
 *     ),
 *     @OA\Property(
 *         property="churches",
 *         type="array",
 *         @OA\Items(ref="#/components/schemas/ChurchResource"),
 *     ),
 *     @OA\Property(
 *         property="type",
 *         type="string",
 *         example="ordinaire"
 *     )
 * )
 */
class ProgramResource extends JsonResource
{
	/**
	 * Transform the resource into an array.
	 *
	 * @return array<string, mixed>
	 */
	public function toArray(Request $request): array
	{
		return [
			'slug' => $this->resource->id,
			'name' => $this->resource->name,
			'theme' => $this->resource->theme,
			'types' => $this->resource->types,
			'day' => $this->resource->day ? DayEnum::from($this->resource->day->value)?->getName() : null,
			'start_hour' => formatDatetimeBasedOnLocale($this->resource->start_hour),
			'end_hour' => formatDatetimeBasedOnLocale($this->resource->end_hour),
			'room' => new RoomResource($this->resource->room)
		];
	}
}
