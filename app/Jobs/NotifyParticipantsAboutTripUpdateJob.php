<?php

namespace App\Jobs;

use App\Notifications\FcmDirectNotification;
use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Bus\Dispatchable;
use Illuminate\Queue\InteractsWithQueue;
use Illuminate\Queue\SerializesModels;

class NotifyParticipantsAboutTripUpdateJob implements ShouldQueue
{
	use Dispatchable, InteractsWithQueue, Queueable, SerializesModels;

	public function __construct(private readonly string $initiatorName, private readonly iterable $participantsTokens)
	{
	}

	public function handle(): void
	{
		$notification = new FcmDirectNotification(
			__("Mise à jour d'informations de trajet"),
			__("Changement d'informations du trajet", ['data' => $this->initiatorName]),
			$this->participantsTokens
		);

		$notification->send();
	}
}
