<?php

namespace App\Notifications;

class FcmNotificationBasicData
{
	/**
	 * Initialise les données de base d'une notification FCM.
	 *
	 * @param string $title Le titre de la notification.
	 * @param string $body Le corps du message de la notification.
	 * @param array|null $data Les données supplémentaires à inclure dans la notification (optionnelles).
	 */
	final public function __construct(
		public string $title, // Le titre de la notification.
		public string $body,  // Le corps du message de la notification.
		public ?array $data = null // Les données supplémentaires à associer à la notification (par défaut null).
	)
	{
	}
}
