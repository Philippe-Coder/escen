<?php

namespace App\Tasks;

use App\Enums\TripStatutEnum;
use App\Jobs\AutoLaunchTripNotificationJob;
use App\Models\Trajet;
use Illuminate\Database\Eloquent\Collection;

class AutoLaunchTripTask
{
	public function __invoke(): void
	{
		$trips = Trajet::query()
			->with("initiator")
			->with("activity")
			->where("status", TripStatutEnum::PENDING)
			->where("departure_time", '<', now())
			->get();

		self::launchTrips($trips);

		// Envoi des notifications FCM
		AutoLaunchTripNotificationJob::dispatch($trips);
	}

	private static function launchTrips(Collection $trips): void
	{
		// Lancement automatique des trajets
		$trips->map(fn(Trajet $trip) => $trip->update(['status' => TripStatutEnum::STARTED]));
	}
}
