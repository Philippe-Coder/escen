<?php

namespace App\Notifications\Validations\Vehicles;

use App\Notifications\FcmNotification;

class VehicleVerificationSuspendedNotification extends FcmNotification
{
	public function __construct(string $locale)
	{
		$this->locale = $locale;

		parent::__construct(
			__("piece automobile suspendue", locale: $this->locale),
			config("sentences.{$this->locale}-vehicle-suspended-notification-title"),
			config("sentences.{$this->locale}-vehicle-suspended-notification-content"),
		);
	}
}
