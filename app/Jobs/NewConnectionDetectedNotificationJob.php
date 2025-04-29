<?php

namespace App\Jobs;

use App\Models\User;
use App\Notifications\NewConnectionDetectedNotification;
use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Bus\Dispatchable;
use Illuminate\Queue\InteractsWithQueue;
use Illuminate\Queue\SerializesModels;

class NewConnectionDetectedNotificationJob implements ShouldQueue
{
	use Dispatchable, InteractsWithQueue, Queueable, SerializesModels;

	public function __construct(private readonly User $user, private readonly array $deviceInfo)
	{
	}

	public function handle(): void
	{
		$this->user->notify(new NewConnectionDetectedNotification(
			$this->user->locale,
			$this->deviceInfo['deviceBrand'] ?? null,
			$this->deviceInfo['deviceModel'] ?? null
		));
	}
}
