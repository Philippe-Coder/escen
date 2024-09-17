<?php

namespace App\Notifications\Channels;

use App\Notifications\FcmNotification;
use App\Traits\FcmNotificationTrait;
use Google\Exception;
use Illuminate\Database\Eloquent\{Builder, Model};
use Illuminate\Notifications\DatabaseNotification;

class FcmChannel
{
	use FcmNotificationTrait;

	/**
	 * @throws Exception
	 */
	public function send(object $notifiable, FcmNotification $notification): void
	{
		$this->sendNotification($notification->basicData(), $notifiable->getAttribute('device_token'));
		$this->storeToDatabase($notifiable, $notification);
	}

	private function storeToDatabase(object $notifiable, FcmNotification $notification): Builder|Model|DatabaseNotification
	{
		return DatabaseNotification::query()->create(
			[
				'id' => $notification->id,
				'type' => $notification::class,
				'notifiable_type' => $notifiable::class,
				'notifiable_id' => $notifiable->id,
				'read_at' => null,
				'data' => $notification->toDatabase($notification),
			]
		);
	}
}
