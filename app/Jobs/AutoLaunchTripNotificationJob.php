<?php

namespace App\Jobs;

use App\Models\Trajet;
use App\Notifications\Trips\WarnInitiatorAboutTripAutoLaunchNotification;
use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Database\Eloquent\Collection;
use Illuminate\Foundation\Bus\Dispatchable;
use Illuminate\Queue\InteractsWithQueue;
use Illuminate\Queue\SerializesModels;

class AutoLaunchTripNotificationJob implements ShouldQueue
{
	use Dispatchable, InteractsWithQueue, Queueable, SerializesModels;

	public function __construct(private readonly Collection $trips)
	{
	}

	public function handle(): void
	{
		// Notification des initiateurs que leur trajet vient d'être lancé automatiquement
		$this->trips->each(fn(Trajet $trip) => $trip->initiator->notify(new WarnInitiatorAboutTripAutoLaunchNotification($trip)));
	}
}
