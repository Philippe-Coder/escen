<?php

namespace App\Jobs;

use App\Models\{Trajet, User};
use App\Notifications\Trips\TripDeletedOrCanceledNotification;
use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Bus\Dispatchable;
use Illuminate\Queue\{InteractsWithQueue, SerializesModels};

class DeletingOrCancelingTripJob implements ShouldQueue
{
	use Dispatchable, InteractsWithQueue, Queueable, SerializesModels;

	public function __construct(private readonly Trajet $trajet)
	{
	}

	public function handle(): void
	{
		$this->trajet->users->each(function (User $user) {
			$user->notify(new TripDeletedOrCanceledNotification(
				$user->locale,
				$user->getFullName(),
				$this->trajet,
			));
		});
	}
}
