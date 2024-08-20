<?php

namespace App\Notifications\Validations\Vehicles;

use App\Notifications\FcmNotification;

class VehicleVerifiedNotification extends FcmNotification
{
	public function __construct(string $locale)
	{
		$this->locale = $locale;

		parent::__construct(
			__('piece automobile validé', locale: $this->locale),
			config("sentences.{$this->locale}-account-verified-notification-title"),
			config("sentences.{$this->locale}-vehicle-verified-notification-content"),
		);
	}
}
