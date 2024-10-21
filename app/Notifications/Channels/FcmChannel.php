<?php

namespace App\Notifications\Channels;

use App\Notifications\FcmNotification;
use App\Traits\FcmNotificationTrait;
use Google\Exception;
use Illuminate\Database\Eloquent\{Builder, Model};
use Illuminate\Notifications\DatabaseNotification;

class FcmChannel
{
	use FcmNotificationTrait;

	/**
	 * Envoie une notification via le canal FCM et stocke la notification dans la base de données.
	 *
	 * @param object $notifiable L'entité à notifier, qui doit implémenter la méthode `getDeviceTokens` pour récupérer les tokens des appareils.
	 * @param FcmNotification $notification La notification à envoyer, qui contient les données de la notification FCM.
	 *
	 * @throws Exception Lance une exception si l'envoi de la notification FCM échoue.
	 */
	public function send(object $notifiable, FcmNotification $notification): void
	{
		// Utilise la méthode du trait pour envoyer la notification via FCM aux tokens associés au notifiable.
		$this->sendNotification($notification->basicData(), $notifiable->getDeviceTokens());

		// Stocke la notification dans la base de données.
		$this->storeToDatabase($notifiable, $notification);
	}

	/**
	 * Stocke les détails de la notification dans la base de données.
	 *
	 * @param object $notifiable L'entité à notifier.
	 * @param FcmNotification $notification La notification contenant les données à sauvegarder.
	 *
	 * @return Builder|Model|DatabaseNotification L'enregistrement de la notification en base de données.
	 */
	private function storeToDatabase(object $notifiable, FcmNotification $notification): Builder|Model|DatabaseNotification
	{
		// Crée une nouvelle entrée dans la table des notifications de la base de données avec les informations pertinentes.
		return DatabaseNotification::query()->create(
			[
				'id' => $notification->id,
				'type' => $notification::class,
				'notifiable_type' => $notifiable::class,
				'notifiable_id' => $notifiable->id,
				'read_at' => null, // La notification n'a pas encore été lue.
				'data' => $notification->toDatabase($notification), // Convertit la notification en format adapté pour la base de données.
			]
		);
	}
}
