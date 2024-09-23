<?php

namespace App\Tasks;

use App\Enums\PaperEnum;
use App\Jobs\VehicleDisabledNotificationJob;
use App\Models\Paper;
use App\Models\Vehicle;

class DisablingExpiredPapersVehicle
{
	public function __invoke(): void
	{
		$papers = Paper::query()
			->with('identifiable.user')
			->whereNot('type', PaperEnum::CARTE_GRISE)
			->where('identifiable_type', Vehicle::class)
			->where('is_valide', true)
			->get()
			->each(function (Paper $paper) {
				if (today()->isAfter($paper->getAttribute('expiration_date'))) {
					$paper->update(['is_valide' => false]);
				}
				return $paper;
			});

		VehicleDisabledNotificationJob::dispatch($papers);
	}
}
