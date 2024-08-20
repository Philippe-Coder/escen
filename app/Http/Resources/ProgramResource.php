<?php

namespace App\Http\Resources;

use App\Models\Church;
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
 *         example="Educational"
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
            'name'=>$this->resource->name,
            'theme'=>$this->resource->theme,
            'churches' => ChurchResource::collection($this->whenLoaded('churches')),
            'type'=>$this->resource->type,
        ];
    }
}
