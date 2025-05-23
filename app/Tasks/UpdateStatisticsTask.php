<?php

namespace App\Tasks;

use App\Models\Activity;
use App\Models\Church;
use App\Models\Department;
use App\Models\ImpactFamily;
use App\Models\Statistic;
use App\Models\Trajet;
use App\Models\User;
use App\Models\Vehicle;

class UpdateStatisticsTask
{
	public function __invoke(): void
	{

		Statistic::query()
			->where("code", Statistic::USERS)
			->increment(
				"value",
				User::query()->whereDate('created_at', today())->count()
			);

		Statistic::query()
			->where('code', Statistic::TRIPS)
			->increment(
				'value',
				Trajet::query()->whereDate('created_at', today())->count()
			);

		Statistic::query()
			->where('code', Statistic::ACTIVITIES)
			->increment(
				'value',
				Activity::query()->whereDate('created_at', today())->count()
			);

		Statistic::query()
			->where('code', Statistic::VEHICLES)
			->increment(
				'value',
				Vehicle::query()->whereDate('created_at', today())->count()
			);

		Statistic::query()
			->where('code', Statistic::DEPARTMENTS_IMPACT_FAMILIES)
			->increment(
				'value',
				Department::query()->whereDate('created_at', today())->count() +
				ImpactFamily::query()->whereDate('created_at', today())->count()
			);

		Statistic::query()
			->where('code', Statistic::CHURCHES)
			->update([
				'value' => Church::count()
			]);
	}
}
