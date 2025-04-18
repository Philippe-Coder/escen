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
				$diff = now()->diffInMinutes($trajet->departure_time);
				$locale = $trajet->initiator->locale->value;
				$delay = $diff == 0 ? __('quelques secondes', locale: $locale) : "$diff minutes";

				(new FcmDirectNotification(
					__("Rappelle de lancement de trajet", locale: $locale),
					__("N'oubliez pas votre trajet", [
						'activity' => $trajet->activity->name,
						'delay' => $delay
					], locale: $locale),
					$trajet->initiator->getDeviceTokens()->toArray()
				))->send();
			}
			);
	}
}
