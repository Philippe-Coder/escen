<?php

namespace App\Notifications;

use App\Services\FCMService;
use Google\Exception;

class FcmDirectNotification
{
	public function __construct(
		private readonly string   $title,
		private readonly string   $body,
		private readonly iterable $deviceTokens,
		private readonly ?array   $data = null
	)
	{
	}

	/**
	 * @throws Exception
	 */
	public function send(): void
	{
		dispatch(fn() => FCMService::sendNotification(
			new FcmNotificationBasicData(
				title: $this->title,
				body: $this->body,
				data: $this->data
			),
			$this->deviceTokens
		));
	}
}
