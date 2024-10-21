<?php

namespace App\Notifications;

use App\Enums\LocaleEnum;
use Illuminate\Bus\Queueable;

class NotifyOtherInitiatorThatAnAppliquantHasBeenAccepted extends FcmNotification
{
	use Queueable;

	/**
	 * Initialise la notification pour informer l'initiateur qu'un appliquant a été accepté sur un autre trajet.
	 *
	 * @param string $initiator Le nom de l'initiateur de l'activité.
	 * @param string $appliquant Le nom de l'appliquant qui a été accepté.
	 * @param string $activityName Le nom de l'activité concernée.
	 * @param LocaleEnum $initiatorLocale La langue locale de l'initiateur pour formuler la phrase correctement.
	 */
	public function __construct(
		private readonly string     $initiator,      // Le nom de l'initiateur.
		private readonly string     $appliquant,     // Le nom de l'appliquant accepté.
		private readonly string     $activityName,   // Le nom de l'activité concernée.
		private readonly LocaleEnum $initiatorLocale // La langue de l'initiateur pour localiser le message.
	)
	{
		// Appelle le constructeur parent de FcmNotification en passant les données spécifiques à la notification.
		parent::__construct(
			__('Annulation'), // Titre de la notification.
			$this->appliquant . ' vient de se retirer', // Corps du message indiquant que l'appliquant s'est retiré.
			$this->getSentence($this->initiatorLocale) // Contenu dynamique généré en fonction de la langue de l'initiateur.
		);
	}

	/**
	 * Génère une phrase localisée qui informe l'initiateur que l'appliquant a été accepté.
	 *
	 * @param LocaleEnum $initiatorLocale La langue locale de l'initiateur.
	 *
	 * @return string La phrase générée et personnalisée en fonction de la langue de l'initiateur.
	 */
	private function getSentence(LocaleEnum $initiatorLocale): string
	{
		// Utilise une fonction d'API pour récupérer une phrase localisée et remplace les variables dans le texte.
		return getApiSentence('appliquant-has-been-accepted', $initiatorLocale)
			->replace(':initiator', $this->initiator)   // Remplace le placeholder de l'initiateur.
			->replace(':appliquant', $this->appliquant) // Remplace le placeholder de l'appliquant.
			->replace(':activity', $this->activityName); // Remplace le placeholder de l'activité.
	}
}
