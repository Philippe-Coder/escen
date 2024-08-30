<?php

namespace App\Notifications\Channels;

use App\Models\User;
use App\Notifications\FcmNotification;
use App\Traits\FcmNotificationTrait;
use Google\Exception;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Notifications\DatabaseNotification;

class FcmChannel
{
	use FcmNotificationTrait;

	/**
	 * @throws Exception
	 */
	public function send(User $user, FcmNotification $notification): void
	{
		$this->sendNotification($notification->basicData(), $user->getAttribute('device_token'));
		$this->storeToDatabase($user, $notification);
	}

	private function storeToDatabase(User $user, FcmNotification $notification): Builder|Model|DatabaseNotification
	{
		return DatabaseNotification::query()->create(
			[
				'id' => $notification->id,
				'type' => $notification::class,
				'notifiable_type' => User::class,
				'notifiable_id' => $user->getAttribute('id'),
				'read_at' => null,
				'data' => $notification->toDatabase($notification),
				'slug' => uniqid()
			]
		);
	}
}
