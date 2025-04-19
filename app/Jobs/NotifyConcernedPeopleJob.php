<?php

namespace App\Jobs;

use App\Models\Activity;
use App\Models\User;
use App\Notifications\Activities\NewActivityPlannedNotification;
use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Bus\Dispatchable;
use Illuminate\Queue\InteractsWithQueue;
use Illuminate\Queue\SerializesModels;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\Notification;

class NotifyConcernedPeopleJob implements ShouldQueue
{
	use Dispatchable, InteractsWithQueue, Queueable, SerializesModels;

	public final const DEPARTMENT = 'department';

	public final const IMPACT_FAMILY = 'impact_family';

	public final const CHURCH = 'church';

	public function __construct(private readonly Collection $notifiablesTypes, private readonly Activity $activity)
	{
	}

	public function handle(): void
	{
		$columns = ['locale', 'firstname', 'lastname', 'id'];

		$applySource = fn($user, $source) => $user->source = $source;

		$notifiable = collect();

		if (
			$this->notifiablesTypes->get('departments', collect())->isNotEmpty() or
			$this->notifiablesTypes->get('impactFamilies', collect())->isNotEmpty()
		) {

			if (($departmentNotifiables = User::query()->whereIn('department_id', $this->notifiablesTypes->get('departments'))
				->with('deviceTokens')
				->get($columns)
				->each(fn($user) => $applySource($user, self::DEPARTMENT)))->isNotEmpty()) {
				$notifiable->add(...$departmentNotifiables);
			}

			if (($impactFamiliesNotifiables = User::query()
				->whereIn('impact_family_id', $this->notifiablesTypes->get('impactFamilies'))
				->with('deviceTokens')
				->get($columns)
				->each(fn($user) => $applySource($user, self::IMPACT_FAMILY)))->isNotEmpty()) {
				$notifiable->add(...$impactFamiliesNotifiables);
			}
		}

		if (
			$this->notifiablesTypes->get('departments', collect())->isEmpty() and
			$this->notifiablesTypes->get('impactFamilies', collect())->isEmpty()
		) {
			$notifiable = User::query()
				->with('deviceTokens')
				->get($columns)
				->where('church_id', auth()->user()->church_id)
				->each(fn($user) => $applySource($user, self::CHURCH));
		}

		$notifiable->unique('id')->each(function ($user) {
			Notification::send(
				$user,
				new NewActivityPlannedNotification(
					$user,
					$this->activity
				)
			);
		});
	}
}
