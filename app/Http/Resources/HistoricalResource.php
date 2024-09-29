<?php

namespace App\Http\Resources;

use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class HistoricalResource extends JsonResource
{
	public function toArray(Request $request): array
	{
		return [
			'offers' => TrajetResource::collection(
				$request->user()
					->trajets()
					->with('reservations.appliquant')
					->with('activity')
					->with('vehicle')
					->orderByDesc('created_at')
					->get()
			),
			'requests' => TrajetResource::collection(
				$request->user()
					->tripParticipations()
					->orderByDesc('departure_time')
					->with('activity')
					->with('vehicle')
					->with('initiator')
					->with(['reservations' => fn(HasMany $builder) => $builder
						->where('user_id', $request->user()->id)
//						->with('appliquant')
						->without(['trajet'])
					])
					->get()
			)
		];
	}
}
