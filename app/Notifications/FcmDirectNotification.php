<?php

namespace App\Notifications;

use App\Jobs\SendFcmNotificationJob;
use Google\Exception;

readonly class FcmDirectNotification
{
	/**
	 * Initialise une notification FCM directe à envoyer à des appareils spécifiques.
	 *
	 * @param string $title Le titre de la notification.
	 * @param string $body Le corps du message de la notification.
	 * @param iterable|string $deviceTokens Les tokens des appareils cibles de la notification.
	 * @param array|null $data Les données supplémentaires à inclure dans la notification (optionnelles).
	 */
	public function __construct(
		protected string          $title,         // Le titre de la notification.
		protected string          $body,          // Le corps du message de la notification.
		protected iterable|string $deviceTokens,  // Les tokens des appareils destinataires.
		protected ?array          $data = null    // Données additionnelles (optionnelles).
	)
	{
	}

	/**
	 * Envoie la notification FCM de façon asynchrone.
	 */
	public function send(): void
	{
		// Envoie la notification via FCM de manière asynchrone avec dispatch.
		SendFcmNotificationJob::dispatch(
			$this->title,
			$this->body,
			$this->data,
			$this->deviceTokens
		);
	}
}
