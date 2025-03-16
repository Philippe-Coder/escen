<?php

namespace App\Tasks;

use App\Enums\ActivityStatusEnum;
use App\Models\Activity;
use App\Models\Box;

class ChangeActivityStatusTask
{
	public function __invoke(): void
	{
		Activity::query()
			->with('trajets.box')
			->where('status', ActivityStatusEnum::COMING)
			->whereDate('end_datetime', '<=', now()->addHour())
			->get()
			->each(function (Activity $activity) {
				$activity->update(['status' => ActivityStatusEnum::PASSED]);
				$activity->trajets->pluck('box')->each(fn(Box $box) => $box->update(['enabled' => false]));
			});

	}
}
