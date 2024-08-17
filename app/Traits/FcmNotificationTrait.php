<?php

namespace App\Traits;

use App\Notifications\FcmNotificationBasicData;
use Illuminate\Support\Facades\Http;

trait FcmNotificationTrait
{
	function sendNotification(FcmNotificationBasicData $fcmNotificationBasicData, $tokens): string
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
			'Authorization' => 'Bearer ' . env('FIREBASE_APP_KEY'),
			'Content-Type' => 'application/json',
		]);

		$response = $request->post(env('FIREBASE_API_URL'), $data);
//		echo($response->body());
		return $response->body();
	}
}
