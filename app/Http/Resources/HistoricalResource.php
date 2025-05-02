<?php

namespace App\Http\Resources;

use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\AnonymousResourceCollection;
use Illuminate\Http\Resources\Json\JsonResource;
use MongoDB\Laravel\Relations\HasMany;

class HistoricalResource extends JsonResource
{
	public function toArray(Request $request): array
	{
		return [
			'offers' => $this->getUserOffers(),
			'requests' => $this->getUserRequests()
		];
	}

	/**
	 * @return AnonymousResourceCollection
	 */
	public function getUserOffers(): AnonymousResourceCollection
	{
		return TrajetResource::collection(
			request()->user()
				->trajets()
				->with('reservations.appliquant')
				->with('activity')
				->with('vehicle')
				->orderByDesc('created_at')
				->get()
				->sortByDesc('reservations.created_at')
		);
	}

	/**
	 * @return AnonymousResourceCollection
	 */
	public function getUserRequests(): AnonymousResourceCollection
	{
		/**
		 * @var User $user
		 */
		$user = request()->user();

		$trajets = $user->reservations()
			->orderByDesc('created_at')
			->with(['trajet'])
			->get()->sortByDesc('departure_time')->pluck('trajet')
			->map(
				fn($trajet) => $trajet->load(['activity', 'vehicle', 'initiator'])
					->load(['reservations' => fn(HasMany $builder) => $builder
						->with('appliquant')
						->without(['trajet'])
						->where('user_id', $user->id)
						->orderByDesc('created_at')
					])
			);

		$trajets = $user
			->tripParticipations()
//			->with("reservations", fn($builder) => $builder
//				->where("user_id", $user->id)
//				->with(['trajet'])
//				->with('appliquant')
//			)
//			->with(['activity', 'vehicle', 'initiator'])
//			->orderByDesc("created_at")
			->with(['activity', 'vehicle', 'initiator'])
			->with(['reservations' => fn(HasMany $builder) => $builder
				->with('appliquant')
				->without(['trajet'])
				->where('user_id', $user->id)
				->orderByDesc('created_at')
			])
			->get();

		return TrajetResource::collection($trajets);
	}
}
