<?php

namespace App\Notifications\Validations\Users;

use App\Notifications\FcmNotification;

class AccountVerifiedNotification extends FcmNotification
{
	public function __construct(string $locale)
	{
		$this->locale = $locale;

		parent::__construct(
			__('Identité validée avec succès', locale:  $this->locale),
			getSentence("account-verified-notification-title"),
			getApiSentence("account-verified-notification-content"),
		);
	}
}
