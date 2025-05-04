<?php

namespace App\Notifications\Validations\Vehicles;

use App\Notifications\FcmNotification;

class VehicleVerifiedNotification extends FcmNotification
{
	/**
	 * Initialise une notification indiquant qu'un véhicule a été vérifié.
	 *
	 * @param string $locale La langue locale à utiliser pour la notification.
	 */
	public function __construct(string $vehicleData, string $locale)
	{
		// Appelle le constructeur parent de FcmNotification avec des données localisées.
		parent::__construct(
			__('Validation de pièces de véhicule', locale: $locale), // Le titre de la notification, localisé.
			getSentence('vehicle-verified-notification-title'),   // Corps de la notification généré dynamiquement.
			getApiSentence('vehicle-verified-notification-content')->replace(":vehicleData", $vehicleData)  // Contenu additionnel généré dynamiquement.
		);
	}
}
