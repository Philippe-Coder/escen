<?php

namespace App\Services;

use App\Notifications\FcmNotificationBasicData;
use Google\Client as GoogleClient;
use Google\Exception;
use Illuminate\Support\Facades\{Http, Storage};
use Illuminate\Http\Client\PendingRequest;

class FCMService
{
	/**
	 * @throws Exception
	 */
	public static function sendNotification(FcmNotificationBasicData $fcmNotificationBasicData, iterable|string $tokens): void
	{

		$access_token = self::initGoogleClient()->getAccessToken()['access_token'];

		$tokens = is_iterable($tokens) ? $tokens : [$tokens];

		$request = Http::withHeaders([
			'Authorization' => "Bearer $access_token",
			'Content-Type' => 'application/json',
		]);

		foreach ($tokens as $token) {
			self::performeNotificationSending($fcmNotificationBasicData, $token, $request);
		}
	}

	/**
	 * @throws Exception
	 */
	private static function initGoogleClient(): GoogleClient
	{
		$client = new GoogleClient();
		$client->setAuthConfig(Storage::path(env("FIREBASE_API_CREDENTIAL_FILE_PATH")));
		$client->addScope('https://www.googleapis.com/auth/firebase.messaging');
		$client->fetchAccessTokenWithAssertion();
		return $client;
	}

	private static function performeNotificationSending(
		FcmNotificationBasicData $basicData,
		string                   $token,
		PendingRequest           $request
	): void
	{
		$data = [
			"message" => [
				"token" => $token,
				"notification" => [
					"title" => $basicData->title,
					"body" => $basicData->body,
				],
				"data" => [
					"content1" => "Ceci est une donnée de test",
				]
			]
		];

		$response = $request->post(env('FIREBASE_API_URL'), $data);
		$response->body();
	}
}
