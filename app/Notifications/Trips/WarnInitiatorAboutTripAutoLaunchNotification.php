<?php

namespace App\Notifications\Trips;

use App\Models\Trajet;
use App\Notifications\FcmNotification;

class WarnInitiatorAboutTripAutoLaunchNotification extends FcmNotification
{
	public function __construct(private readonly Trajet $trip)
	{
		parent::__construct(
			__("Lancement d'un trajet"),
			__("Un trajet vient d'être automatiquement lancé"),
			$this->getSentence()
		);
	}

	private function getSentence(): string
	{
		return transformStringBasedOnTokens(getApiSentence('trip-auto-launch', $this->trip->initiator->locale), [
			'initiator' => $this->trip->initiator->getFullName(),
			'type' => $this->trip->type->translated($this->trip->initiator->locale),
			'activity' => $this->trip->activity->name,
			'date' => $this->trip->departure_date
		]);
	}
}
