<?php

namespace App\Notifications\Accounts;

use App\Enums\LocaleEnum;
use App\Notifications\FcmNotification;

class AccountDeletingCanceledNotification extends FcmNotification
{
	public function __construct(LocaleEnum $locale)
	{
		$this->locale = $locale;

		parent::__construct(
			__("Suppression de compte annulée", locale: $this->locale),
			__("Procédure de suppression de compte annulée avec succès", $locale),
			getApiSentence("cancel-account-deleting", $locale),
		);
	}
}
