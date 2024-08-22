<?php

namespace App\Notifications\Validations\Vehicles;

use App\Notifications\FcmNotification;

class VehicleVerifiedNotification extends FcmNotification
{
	public function __construct(string $locale)
	{


		parent::__construct(
			__('Validation de pièces de véhicule', locale: $locale),
			config("sentences.{$locale}-vehicle-verified-notification-title"),
			config("sentences.{$locale}-vehicle-verified-notification-content"),
		);
	}
}
