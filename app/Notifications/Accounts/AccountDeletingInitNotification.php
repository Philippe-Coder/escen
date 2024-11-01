<?php

namespace App\Notifications\Accounts;

use App\Enums\LocaleEnum;
use App\Notifications\FcmNotification;

class AccountDeletingInitNotification extends FcmNotification
{
	public function __construct(string $locale)
	{
		parent::__construct(
			__("Suppression de compte", locale: $locale),
			__("Procédure de suppression de compte lancée avec succès", locale: $locale),
			getApiSentence("init-account-deleting", LocaleEnum::tryFromAppLocale($locale)),
		);
	}
}
