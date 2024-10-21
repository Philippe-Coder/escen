<?php

namespace App\Notifications\Validations\Users;

use App\Notifications\FcmNotification;

class AccountVerifiedNotification extends FcmNotification
{
	/**
	 * Initialise une notification indiquant qu'un compte a été validé avec succès.
	 *
	 * @param string $locale La langue locale à utiliser pour la notification.
	 */
	public function __construct(string $locale)
	{
		$this->locale = $locale; // Stocke la locale pour une utilisation ultérieure.

		// Appelle le constructeur parent de FcmNotification avec des données localisées.
		parent::__construct(
			__('Identité validée avec succès', locale: $this->locale), // Titre de la notification, localisé.
			getSentence('account-verified-notification-title'), // Corps de la notification pour le titre, localisé.
			getApiSentence('account-verified-notification-content') // Contenu additionnel de la notification, localisé.
		);
	}
}
