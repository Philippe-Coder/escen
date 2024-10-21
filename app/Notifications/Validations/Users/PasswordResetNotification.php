<?php

namespace App\Notifications\Validations\Users;

use App\Enums\LocaleEnum;
use App\Notifications\FcmNotification;

class PasswordResetNotification extends FcmNotification
{
	/**
	 * Initialise une notification indiquant qu'un mot de passe a été réinitialisé.
	 *
	 * @param LocaleEnum $locale L'énumération représentant la langue locale à utiliser pour la notification.
	 */
	public function __construct(LocaleEnum $locale)
	{
		// Convertit la locale en format camel case pour une utilisation ultérieure.
		$this->locale = $locale->camelLowerName();

		// Appelle le constructeur parent de FcmNotification avec des données localisées.
		parent::__construct(
			__('Mot de passe réinitialisé', locale: $this->locale), // Titre de la notification, localisé.
			__('Votre mot de passe a été réinitialisé avec succès', locale: $this->locale), // Corps de la notification, localisé.
			'<p>' . __('Votre mot de passe a été réinitialisé avec succès. Merci pour votre confiance', locale: $this->locale) . '</p>' // Contenu additionnel, formaté en HTML.
		);
	}
}
