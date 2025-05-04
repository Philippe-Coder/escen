<?php

namespace App\Notifications\Validations\Vehicles;

use App\Enums\LocaleEnum;
use App\Notifications\FcmNotification;

class VehicleVerificationSuspendedNotification extends FcmNotification
{
	/**
	 * Initialise une notification indiquant qu'une vérification de véhicule a été suspendue.
	 *
	 * @param string $vehicleData
	 * @param string $motif
	 * @param LocaleEnum $userLocale
	 */
	public function __construct(string $vehicleData, string $motif, LocaleEnum $userLocale)
	{
		// Appelle le constructeur parent de FcmNotification avec des données localisées.
		parent::__construct(
			__('Invalidation des papiers de véhicule', ['data' => $vehicleData], $userLocale->camelLowerName()), // Titre de la notification, localisé.
			getSentence('vehicle-suspended-notification-title', $userLocale), // Corps de la notification, localisé.
			transformStringBasedOnTokens(
				getApiSentence('vehicle-suspended-notification-content', $userLocale), [
					'motif' => $motif,
					'vehicleData' => $vehicleData,
				]
			), // Contenu dynamique de la notification.
		);
	}
}
