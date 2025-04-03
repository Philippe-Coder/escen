<?php

namespace App\Notifications;

use App\Services\FCMService;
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
		private string   $title,         // Le titre de la notification.
		private string   $body,          // Le corps du message de la notification.
		private iterable|string $deviceTokens,  // Les tokens des appareils destinataires.
		private ?array   $data = null    // Données additionnelles (optionnelles).
	)
	{
	}

	/**
	 * Envoie la notification FCM de façon asynchrone.
	 *
	 * @throws Exception Lance une exception si une erreur survient lors de l'envoi.
	 */
	public function send(): void
	{
		dd($this);
		// Envoie la notification via FCM de manière asynchrone avec dispatch.
		dispatch(fn() => FCMService::sendNotification(
			new FcmNotificationBasicData(
				title: $this->title, // Passe le titre de la notification.
				body: $this->body,   // Passe le corps de la notification.
				data: $this->data    // Passe les données supplémentaires si présentes.
			),
			$this->deviceTokens  // Passe les tokens des appareils destinataires.
		));
	}
}
