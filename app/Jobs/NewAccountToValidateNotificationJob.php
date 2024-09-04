<?php

namespace App\Jobs;

use App\Enums\GenderEnum;
use App\Models\Admin;
use App\Notifications\Validations\Users\NewAccountToValidateNotification;
use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Bus\Dispatchable;
use Illuminate\Queue\InteractsWithQueue;
use Illuminate\Queue\SerializesModels;

class NewAccountToValidateNotificationJob implements ShouldQueue
{
	use Dispatchable, InteractsWithQueue, Queueable, SerializesModels;

	public function __construct(private readonly string $fullName, private readonly string $slug, private readonly int $churchId)
	{
	}

	public function handle(): void
	{
		Admin::query()->where('church_id', $this->churchId)->get()->each(function (Admin $admin) {
			$admin->notify(new NewAccountToValidateNotification(
				$this->fullName,
				$this->slug,
				$admin->locale
			));
		});
	}
}
