<?php

namespace App\Notifications;

use App\Notifications\Channels\FcmChannel;
use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Notifications\Notification;

class FcmNotification extends Notification implements ShouldQueue
{
	use Queueable;

	/**
	 * Initialise une nouvelle instance de la notification FCM.
	 *
	 * @param string $title Le titre de la notification.
	 * @param string $body Le corps du message de la notification.
	 * @param string $content Contenu additionnel ou détails de la notification.
	 */
	public function __construct(
		public string $title,
		public string $body,
		public string $content,
	)
	{
	}

	/**
	 * Spécifie le canal à utiliser pour cette notification, ici le canal FCM.
	 *
	 * @param object $notifiable L'entité à notifier.
	 *
	 * @return string Le nom de la classe du canal de notification à utiliser (FcmChannel).
	 */
	public function via($notifiable): string
	{
		// Retourne le canal de notification FCM pour envoyer cette notification.
		return FcmChannel::class;
	}

	/**
	 * Prépare les données de base pour l'envoi de la notification FCM.
	 *
	 * @return FcmNotificationBasicData Un objet contenant le titre et le corps de la notification.
	 */
	public function basicData(): FcmNotificationBasicData
	{
		// Crée et retourne un objet FcmNotificationBasicData avec les informations de base de la notification.
		return new FcmNotificationBasicData($this->title, $this->body);
	}

	/**
	 * Structure les données de la notification pour l'enregistrement en base de données.
	 *
	 * @param self $notification L'instance de la notification à sauvegarder.
	 *
	 * @return array Un tableau associatif contenant les détails de la notification à stocker.
	 */
	public function toDatabase(self $notification): array
	{
		// Retourne un tableau contenant les informations de la notification (titre, corps et contenu) pour l'enregistrement en base de données.
		return [
			'title' => $notification->title,
			'body' => $notification->body,
			'content' => $notification->content,
		];
	}
}
