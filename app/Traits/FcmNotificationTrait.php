<?php

namespace App\Traits;

use App\Notifications\FcmNotificationBasicData;
use App\Services\FCMService;

trait FcmNotificationTrait
{
	function sendNotification(FcmNotificationBasicData $fcmNotificationBasicData, $tokens): void
	{
		FCMService::sendNotification($fcmNotificationBasicData, $tokens);
	}
}
