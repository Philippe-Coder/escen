<?php

namespace App\Jobs;

use App\Enums\DemandeStatutEnum;
use App\Models\Activity;
use App\Models\Trajet;
use App\Models\TrajetUser;
use App\Notifications\TrajetCancelBasedOnItActivityNotification;
use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Bus\Dispatchable;
use Illuminate\Queue\InteractsWithQueue;
use Illuminate\Queue\SerializesModels;

class CancelTrajetBasedOnItActivityJob implements ShouldQueue
{
	use Dispatchable, InteractsWithQueue, Queueable, SerializesModels;

	public function __construct(private readonly Activity $activity)
	{
	}

	public function handle(): void
	{
		$this->activity->trajets()->update(['updated_at' => now()]);

		$this->activity->trajets->each(function (Trajet $trajet) {
			$trajet->reservations()->update(["status" => DemandeStatutEnum::CANCELED]);

			// Notification des participants
			$trajet->reservations->each(function (TrajetUser $reservation) use ($trajet) {
        ($appliquant = $reservation->appliquant)->notify(new TrajetCancelBasedOnItActivityNotification(
					$trajet->activity->name,
	        $trajet->activity->date,
	        $appliquant->locale,
        ));
      });

			// Notification de l'initiateur
			$trajet->initiator->notify(new TrajetCancelBasedOnItActivityNotification(
				$trajet->activity->name,
				$trajet->activity->date,
				$trajet->initiator->locale,
				true
			));
		});
	}
}
