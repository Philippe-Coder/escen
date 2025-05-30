<?php

namespace App\Console;

use App\Tasks\{AutoLaunchTripTask,
	ChangeActivityStatusTask,
	ComputeUserRateTask,
	DeleteUsersTask,
	DisablingExpiredPapersVehicle,
	RemoveUnusedLocation,
	UpdateStatisticsTask,
	WarnInitiatorToLaunchTripTask
};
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
		$schedule->call(UpdateStatisticsTask::class)->daily();

		$schedule->call(ChangeActivityStatusTask::class)->everyThirtyMinutes();

		$schedule->call(WarnInitiatorToLaunchTripTask::class)->everyFiveMinutes();
		$schedule->call(AutoLaunchTripTask::class)->everyFiveMinutes();

		// Rotation des logs le dernier jour du mois à minuit
		$schedule->command('app:rotate-logs')->monthly()->when(fn() => now()->endOfMonth()->isToday());
	}

	protected function commands(): void
	{
		$this->load(__DIR__ . '/Commands');

		require base_path('routes/console.php');
	}
}
