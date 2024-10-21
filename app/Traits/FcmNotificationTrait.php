<?php

namespace App\Traits;

use App\Notifications\FcmNotificationBasicData;
use App\Services\FCMService;
use Google\Exception;

trait FcmNotificationTrait
{
	/**
	 * Envoie une notification via FCM en utilisant le service FCM.
	 *
	 * Ce trait permet à n'importe quelle classe qui l'utilise d'envoyer des notifications sans avoir à redéfinir la logique d'envoi.
	 *
	 * @param FcmNotificationBasicData $fcmNotificationBasicData Objet contenant les données de base de la notification (titre, corps, données supplémentaires).
	 * @param iterable|string $tokens Un ou plusieurs tokens représentant les destinataires de la notification.
	 *
	 * @throws Exception Lance une exception si l'envoi de la notification échoue.
	 */
	function sendNotification(FcmNotificationBasicData $fcmNotificationBasicData, iterable|string $tokens): void
	{
		// Utilise le service FCM pour envoyer la notification aux tokens spécifiés.
		FCMService::sendNotification($fcmNotificationBasicData, $tokens);
	}
}
