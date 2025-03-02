<?php

namespace App\Notifications\Validations\Users;

use App\Notifications\FcmNotification;

class AccountVerificationSuspendedNotification extends FcmNotification
{
	public function __construct(string $locale)
	{
		parent::__construct(
			__("Validation d'identité suspendue", locale: $locale),
			getApiSentence("account-suspended-notification-title"),
			getApiSentence("account-suspended-notification-content"),
		);
	}
}
