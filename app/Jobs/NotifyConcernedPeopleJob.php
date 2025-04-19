<?php

namespace App\Jobs;

use App\Models\Activity;
use App\Models\Church;
use App\Models\User;
use App\Notifications\Activities\NewActivityPlannedNotification;
use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Bus\Dispatchable;
use Illuminate\Queue\InteractsWithQueue;
use Illuminate\Queue\SerializesModels;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\Notification;
use MongoDB\Laravel\Eloquent\Builder;

class NotifyConcernedPeopleJob implements ShouldQueue
{
	use Dispatchable, InteractsWithQueue, Queueable, SerializesModels;

	public final const DEPARTMENT = 'department';
	public final const IMPACT_FAMILY = 'impact_family';
	public final const CHURCH = 'church';

	public final const COLUMNS = ['locale', 'firstname', 'lastname', 'id'];
	private Collection $departments;
	private Collection $impactFamilies;
	private Church $church;

	public function __construct(Collection $notifiablesTypes, private readonly Activity $activity)
	{
		$this->departments = collect($notifiablesTypes->get('departments'));
		$this->impactFamilies = collect($notifiablesTypes->get('impactFamilies'));
		$this->church = $this->activity->church;
	}

	public function handle(): void
	{
		$applySource = fn($user, $source) => $user->source = $source;

		$notifiable = collect();

		if (
			$this->departments->isNotEmpty() or
			$this->impactFamilies->isNotEmpty()
		) {

			$this->getUserFromDepartments($this->departments)
				->each(fn($user) => $applySource($user, self::DEPARTMENT))
				->each(fn($user) => $notifiable->add($user));

			$this->getUserFromImpactFamilies($this->impactFamilies)
				->each(fn($user) => $applySource($user, self::IMPACT_FAMILY))
				->each(fn($user) => $notifiable->add($user));
		}

		if (
			$this->departments->isEmpty() and
			$this->impactFamilies->isEmpty()
		) {

			$notifiable = User::query()
				->with('deviceTokens')
				->where('church_id', $this->activity->church_id)
				->get(static::COLUMNS)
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

	public function getUserFromDepartments($departmentIds = ['*']): \Illuminate\Database\Eloquent\Collection|array
	{
		return User::query()
			->when(
				$departmentIds[0] === '*',
				fn(Builder $builder) => $builder->whereIn('department_id', $this->church->departments()->pluck('id')),
				fn(Builder $builder) => $builder->whereIn('department_id', $departmentIds),
			)
			->get(static::COLUMNS);
	}


	public function getUserFromImpactFamilies($impactFamiliesIds = ['*']): \Illuminate\Database\Eloquent\Collection|array
	{
		return User::query()
			->when(
				$impactFamiliesIds[0] === '*',
				fn(Builder $builder) => $builder->whereIn('impact_family_id', $this->church->impactFamilies()->pluck('id')),
				fn(Builder $builder) => $builder->whereIn('impact_family_id', $impactFamiliesIds),
			)
			->get(static::COLUMNS);
	}
}
