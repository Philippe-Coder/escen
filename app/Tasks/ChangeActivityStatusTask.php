<?php

namespace App\Tasks;

use App\Enums\ActivityStatusEnum;
use App\Models\Activity;

class ChangeActivityStatusTask
{
	public function __invoke(): void
	{
		Activity::query()
			->where('status', ActivityStatusEnum::COMING)
			->whereDate('end_datetime', '<=', now())
			->update(['status' => ActivityStatusEnum::PASSED]);
	}
}
