<?php

namespace App\Notifications;

use App\Notifications\Channels\FcmChannel;
use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Notifications\Notification;

class FcmNotification extends Notification implements ShouldQueue
{
	use Queueable;

	public function via($notifiable): string
	{
		return FcmChannel::class;
	}

	public function __construct(
		public string $title,
		public string $body,
		public string $content,
	)
	{
	}

	public function basicData(): FcmNotificationBasicData
	{
		return new FcmNotificationBasicData($this->title, $this->body);
	}

	public function toDatabase(self $notification): array
	{
		return [
			'title' => $notification->title,
			'body' => $notification->body,
			'content' => $notification->content,
		];
	}
}
