<?php

namespace App\Services;

use App\Notifications\FcmNotificationBasicData;
use Illuminate\Support\Facades\Http;

class FCMService
{
	public static function sendNotification(FcmNotificationBasicData $fcmNotificationBasicData, $tokens): string
	{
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
			'Authorization' => 'Bearer ' . env('FIREBASE_ACCESS_TOKEN'),
			'Content-Type' => 'application/json',
		]);

		$response = $request->post(env('FIREBASE_API_URL'), $data);
//		echo($response->body());
		return $response->body();
	}
}
