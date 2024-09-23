<?php

namespace App\Jobs;

use App\Models\Paper;
use App\Notifications\Validations\Vehicles\VehicleDisabledNotification;
use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Bus\Dispatchable;
use Illuminate\Queue\InteractsWithQueue;
use Illuminate\Queue\SerializesModels;
use Illuminate\Support\Collection;

class VehicleDisabledNotificationJob implements ShouldQueue
{
	use Dispatchable, InteractsWithQueue, Queueable, SerializesModels;

	public function __construct(private readonly Collection $papers)
	{
	}

	public function handle(): void
	{
		$this->papers->each(function (Paper $paper) {
			$paper->identifiable->user->notify(new VehicleDisabledNotification($paper));
		});
	}
}
