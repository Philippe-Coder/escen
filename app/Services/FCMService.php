<?php

namespace App\Services;

use App\Notifications\FcmNotificationBasicData;
use Google\Client as GoogleClient;
use Google\Exception;
use Illuminate\Support\Facades\{Http, Storage};

class FCMService
{
	/**
	 * @throws Exception
	 */
	public static function sendNotification(FcmNotificationBasicData $fcmNotificationBasicData, $tokens): string
	{

		$client = new GoogleClient();
		$client->setAuthConfig(Storage::path(env("FIREBASE_API_CREDENTIAL_FILE_PATH")));
		$client->addScope('https://www.googleapis.com/auth/firebase.messaging');
		$client->fetchAccessTokenWithAssertion();
		$token = $client->getAccessToken();

		$access_token = $token['access_token'];

		$data = [
			"message" => [
				"token" => $tokens,
				"notification" => [
					"title" => $fcmNotificationBasicData->title,
					"body" => $fcmNotificationBasicData->body,
				]
			]
		];

		$request = Http::withHeaders([
			'Authorization' => "Bearer $access_token",
			'Content-Type' => 'application/json',
		]);

		$response = $request->post(env('FIREBASE_API_URL'), $data);
//		echo($response->body());
		return $response->body();
	}
}
