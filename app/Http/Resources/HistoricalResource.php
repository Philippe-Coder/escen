<?php

namespace App\Http\Resources;

use App\Models\User;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\AnonymousResourceCollection;
use Illuminate\Http\Resources\Json\JsonResource;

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
//		dd($user->reservations()->with(['trajet'])
//			->pluck('trajet_id'));

		$trajets = $user->reservations()->with(['trajet'])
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

		return TrajetResource::collection($trajets);

		/*TrajetResource::collection(
			$request->user()
				->tripParticipations()
				->orderByDesc('departure_time')
				->with('activity')
				->with('vehicle')
				->with('initiator')
				->with(['reservations' => fn(HasMany $builder) => $builder
					->with('appliquant')
					->without(['trajet'])
					->where('user_id', $request->user()->id)
					->orderByDesc('created_at')
				])
				->get()
				->unique('id')
		);*/
	}
}
