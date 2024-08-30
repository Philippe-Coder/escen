<?php

namespace App\Traits;

use App\Notifications\FcmNotificationBasicData;
use App\Services\FCMService;
use Google\Exception;

trait FcmNotificationTrait
{
	/**
	 * @throws Exception
	 */
	function sendNotification(FcmNotificationBasicData $fcmNotificationBasicData, $tokens): void
	{
		FCMService::sendNotification($fcmNotificationBasicData, $tokens);
	}
}
