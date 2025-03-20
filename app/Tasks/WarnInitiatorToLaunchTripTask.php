<?php

namespace App\Tasks;

use App\Enums\TripStatutEnum;
use App\Models\Trajet;
use App\Notifications\FcmDirectNotification;

class WarnInitiatorToLaunchTripTask
{
	public function __invoke(): void
	{
		$time = now();
		$timeEnd = $time->copy()->addMinutes(5);

		Trajet::query()
			->with('initiator')
			->with('activity')
			->where('status', TripStatutEnum::PENDING)
			->where('departure_time', '>=', $time)
			->where('departure_time', '<=', $timeEnd)
			->get()->each(function (Trajet $trajet) {
				(new FcmDirectNotification(
					__("Rappelle de lancement de trajet"),
					__("N'oubliez pas de lancer votre trajet pour :activity qui commence dan :delay ", [
						'activity' => $trajet->activity->name,
						'delay' => formatDatetimeBasedOnLocale($trajet->departure_time)
					]),
					$trajet->initiator->getDeviceTokens()
				))->send();
			}
			);
	}
}
