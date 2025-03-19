<?php

namespace App\Tasks;

use App\Enums\TripStatutEnum;
use App\Models\Trajet;
use App\Notifications\FcmDirectNotification;

class WarnInitiatorToLaunchTrip
{
	public function __invoke(): void
	{
		Trajet::query()
			->with("initiator")
			->with("activity")
			->where("status", TripStatutEnum::PENDING)
			->whereDate("departure_date", '<', now()->addMinutes(5))
			->get()->each(fn(Trajet $trajet) => (new FcmDirectNotification(
				__("Rappelle de lancement de trajet"),
				__("N'oubliez pas de lancer votre trajet pour :activity qui commence dan :delay ", [
					'activity' => $trajet->activity->name,
					'delay' => formatDatetimeBasedOnLocale($trajet->departure_time)
				]),
				$trajet->initiator->getDeviceTokens()
			))
			);
	}
}
