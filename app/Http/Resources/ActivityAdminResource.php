<?php

namespace App\Http\Resources;

use App\Models\Department;
use App\Models\ImpactFamily;
use Illuminate\Database\Eloquent\Collection;
use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class ActivityAdminResource extends JsonResource
{

	public function toArray(Request $request): array
	{
		return [
			'slug' => $this->resource->slug,
			'name' => $this->resource->name,
			'description' => $this->resource->content,
			'church' => new ChurchResource($this->whenLoaded('church')),
			'location' => new LocationResource($this->resource->location),
			'date' => formatDateBasedOnLocale($this->resource->date),
			'time' => formatTimeBasedOnLocale($this->resource->date),
			'program' => new ProgramResource($this->whenLoaded('program')),
			'trajets' => TrajetResource::collection($this->whenLoaded('trajets')),
//			'reservations' => TrajetUserResource::collection($this->resource->trajets->pluck(('reservations'))),
			'reservations' => TrajetUserResource::collection($this->whenLoaded('reservations')), // Vérifier pourquoi ça marche sans le tableau vide comme valeur par défaut
			'reservationsCount' => $this->whenCounted('reservations_count'),
			'specialImpactFamily' => $this->resource->impactFamilies()->where('impact_families.id', $request->user()->department_id)->exists(),
			'specialDepartment' => $this->resource->departments()->where('departments.id', $request->user()->department_id)->exists(),
			'youtubeLink' => $this->whenNotNull($this->resource->youtube, ""),
			'instagramLink' => $this->whenNotNull($this->resource->instagram, ""),
			'facebookLink' => $this->whenNotNull($this->resource->facebook, ""),
			'online' => $this->resource->is_online,
			'in_person' => $this->resource->is_in_person,
			'room' => new RoomResource($this->resource->room),
			'image' => new ImageResource($this->resource->image),
			'trajetCount' => $this->resource->activeTrajets_count ?? $this->resource->activeTrajets()->count(),
			'start_datetime' => formatDateForApi($this->resource->date),
			'end_datetime' => formatDateForApi($this->resource->end_datetime),
			'departments' => DepartmentResource::collection($this->extractDepartments()),
			'impactFamilies' => ImpactFamilyResource::collection($this->extractImpactFamilies())
		];
	}

	private function extractDepartments(): Collection
	{
		return Department::query()->whereIn("id", $this->resource->departments->pluck('activityable_id'))->get(["slug", "name"]);
	}

	private function extractImpactFamilies(): Collection
	{
		return ImpactFamily::query()->whereIn("id", $this->resource->impactFamilies->pluck('activityable_id'))->get(['slug', 'name']);
	}
}
