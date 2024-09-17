<?php

namespace App\Notifications\Validations\Users;

use App\Enums\LocaleEnum;
use App\Notifications\FcmNotification;

class PasswordResetNotification extends FcmNotification
{
	public function __construct(LocaleEnum $locale)
	{
		$this->locale = $locale->camelLowerName();

		parent::__construct(
			__("Mot de passe réinitialisé", locale: $this->locale),
			__("Votre mot de passe a été réinitialisé avec succès", locale: $this->locale),
			"<p>" . __("Votre mot de passe a été réinitialisé avec succès. Merci pour votre confiance", locale: $this->locale) . "</p>",
		);
	}
}
