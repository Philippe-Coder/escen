<?php

namespace App\Notifications\Validations\Vehicles;

use App\Enums\LocaleEnum;
use App\Notifications\FcmNotification;

class VehicleVerificationSuspendedNotification extends FcmNotification
{
	/**
	 * Initialise une notification indiquant qu'une vérification de véhicule a été suspendue.
	 *
	 * @param string $locale La langue locale à utiliser pour la notification.
	 */
	public function __construct(string $locale)
	{
		// Appelle le constructeur parent de FcmNotification avec des données localisées.
		parent::__construct(
			__('pièce automobile suspendue', locale: $locale), // Titre de la notification, localisé.
			getApiSentence('vehicle-suspended-notification-content', LocaleEnum::tryFromAppLocale($locale)), // Contenu dynamique de la notification.
			getApiSentence('vehicle-suspended-notification-title', LocaleEnum::tryFromAppLocale($locale)), // Corps de la notification, localisé.
		);
	}
}
