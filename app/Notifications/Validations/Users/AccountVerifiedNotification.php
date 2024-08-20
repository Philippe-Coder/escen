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
			config("sentences.{$this->locale}-account-verified-notification-title"),
			config("sentences.{$this->locale}-account-verified-notification-content"),
		);
	}
}
