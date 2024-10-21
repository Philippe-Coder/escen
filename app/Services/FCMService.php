<?php

namespace App\Services;

use App\Notifications\FcmNotificationBasicData;
use Google\{Client as GoogleClient, Exception};
use Illuminate\Http\Client\PendingRequest;
use Illuminate\Support\Facades\{Http, Storage};

class FCMService
{
	/**
	 * Envoie une notification via Firebase Cloud Messaging (FCM) à un ou plusieurs tokens de destinataires.
	 *
	 * @param FcmNotificationBasicData $fcmNotificationBasicData Objet contenant les données de base de la notification (titre, corps, données supplémentaires).
	 * @param iterable|string $tokens Une chaîne de caractères (token unique) ou un ensemble de tokens représentant les destinataires de la notification.
	 *
	 * @throws Exception Lance une exception si l'initialisation du client Google rencontre une erreur.
	 */
	public static function sendNotification(FcmNotificationBasicData $fcmNotificationBasicData, iterable|string $tokens): void
	{
		// Récupère le jeton d'accès via le client Google pour authentifier les requêtes FCM.
		$access_token = self::initGoogleClient()->getAccessToken()['access_token'];

		// Si un seul token est fourni, le convertir en tableau pour uniformiser le traitement.
		$tokens = is_iterable($tokens) ? $tokens : [$tokens];

		// Prépare la requête HTTP avec les en-têtes nécessaires (authentification et type de contenu).
		$request = Http::withHeaders([
			'Authorization' => "Bearer $access_token",
			'Content-Type' => 'application/json',
		]);

		// Envoie la notification pour chaque token.
		foreach ($tokens as $token) {
			self::performNotificationSending($fcmNotificationBasicData, $token, $request);
		}
	}

	/**
	 * Initialise et configure un client Google pour authentifier les requêtes vers l'API FCM.
	 *
	 * @return GoogleClient Le client Google configuré avec les informations d'authentification.
	 *
	 * @throws Exception Lance une exception si l'authentification via le fichier des identifiants échoue.
	 */
	private static function initGoogleClient(): GoogleClient
	{
		$client = new GoogleClient();
		// Charge le fichier d'identifiants de l'API Firebase depuis le système de stockage.
		$client->setAuthConfig(Storage::path(env('FIREBASE_API_CREDENTIAL_FILE_PATH')));
		// Ajoute la portée spécifique pour Firebase Cloud Messaging.
		$client->addScope('https://www.googleapis.com/auth/firebase.messaging');
		// Récupère un jeton d'accès pour l'authentification basée sur une assertion.
		$client->fetchAccessTokenWithAssertion();
		return $client;
	}

	/**
	 * Effectue l'envoi d'une notification pour un destinataire spécifique via FCM.
	 *
	 * @param FcmNotificationBasicData $basicData Données de base de la notification à envoyer (titre, corps, etc.).
	 * @param string $token Le token du destinataire pour lequel la notification est envoyée.
	 * @param PendingRequest $request Requête HTTP configurée pour l'envoi de la notification.
	 */
	private static function performNotificationSending(
		FcmNotificationBasicData $basicData,
		string                   $token,
		PendingRequest           $request
	): void
	{
		// Structure les données du message à envoyer, y compris le token du destinataire et le contenu de la notification.
		$data = [
			'message' => [
				'token' => $token,
				'notification' => [
					'title' => $basicData->title,
					'body' => $basicData->body,
				],
				'data' => $basicData->data
			]
		];

		// Envoie la requête POST à l'API FCM avec les données de la notification.
		$response = $request->post(env('FIREBASE_API_URL'), $data);

		// Optionnel : traite la réponse, ici simplement pour vérifier le corps de la réponse HTTP.
		$response->body();
	}
}
