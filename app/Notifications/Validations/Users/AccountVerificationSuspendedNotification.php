<?php

namespace App\Notifications\Validations\Users;

use App\Notifications\FcmNotification;

class AccountVerificationSuspendedNotification extends FcmNotification
{
	public function __construct(string $locale)
	{
		$this->locale = $locale;

		parent::__construct(
			__("Validation d'identité suspendue", locale: $this->locale),
			getApiSentence("account-suspended-notification-title"),
			getApiSentence("account-suspended-notification-content"),
		);
	}
}
