<?php

namespace App\Notifications\Users\Validations;

use App\Notifications\FcmNotification;

class AccountVerificationSuspendedNotification extends FcmNotification
{
	public function __construct(string $locale)
	{
		$this->locale = $locale;

		parent::__construct(
			__("Validation d'identité suspendue", locale: $this->locale),
			config("sentences.{$this->locale}-account-suspended-notification-title"),
			config("sentences.{$this->locale}-account-suspended-notification-content"),
		);
	}
}
