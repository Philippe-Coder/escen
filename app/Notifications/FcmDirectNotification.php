<?php

namespace App\Notifications;

use App\Services\FCMService;
use Google\Exception;
use Illuminate\Bus\Queueable;

class FcmDirectNotification
{
	use Queueable;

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
