<?php

namespace App\Notifications\Trips;

use App\Enums\LocaleEnum;
use App\Notifications\FcmNotification;

/***
 * Notification de demande d'intégration à un trajet
 *
 * Elle permet de notifier l'utilisateur qu'un autre voudrait réserver des places chez lui
 */
class TripIntegrationRequestNotification extends FcmNotification
{
	public function __construct(LocaleEnum $locale)
	{
		parent::__construct(
			__("Demande de réservation", locale: $locale->camelLowerName()),
			__("Nouvelle réservation reçue"),
			getSentence("reservation-asking-message", $locale)
		);
	}
}
