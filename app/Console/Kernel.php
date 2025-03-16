<?php

namespace App\Console;

use App\Tasks\{ChangeActivityStatusTask,
	ComputeUserRateTask,
	DeleteUsersTask,
	DisablingExpiredPapersVehicle,
	RemoveUnusedLocation};
use Illuminate\Console\Scheduling\Schedule;
use Illuminate\Foundation\Console\Kernel as ConsoleKernel;

class Kernel extends ConsoleKernel
{

	protected function schedule(Schedule $schedule): void
	{
		$schedule->call(RemoveUnusedLocation::class)->weekly();
		$schedule->call(DisablingExpiredPapersVehicle::class)->daily();
		$schedule->call(ComputeUserRateTask::class)->daily();
		$schedule->call(DeleteUsersTask::class)->daily();
		$schedule->call(ChangeActivityStatusTask::class)->everyThirtyMinutes();
		// $schedule->command('inspire')->hourly();
	}

	protected function commands(): void
	{
		$this->load(__DIR__ . '/Commands');

		require base_path('routes/console.php');
	}
}
