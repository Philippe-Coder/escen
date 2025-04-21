<?php

namespace App\Jobs;

use App\Models\{Activity, Church, Department, ImpactFamily, User};
use App\Notifications\Activities\NewActivityPlannedNotification;
use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Database\Eloquent\Collection as EloquentCollection;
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

	public function __construct(private readonly Activity $activity)
	{
		$this->departments = collect($this->activity->activityables->where('activityable_type', Department::class));
		$this->impactFamilies = collect($this->activity->activityables->where('activityable_type', ImpactFamily::class));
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

			$this->getUserFromDepartments()
				->each(fn($user) => $applySource($user, self::DEPARTMENT))
				->each(fn($user) => $notifiable->add($user));

			$this->getUserFromImpactFamilies()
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

	public function getUserFromDepartments(): EloquentCollection
	{
		return User::query()
			->when(
				$this->departments->contains($this->departments->contains("activityable_id", "*")),
				fn(Builder $builder) => $builder->whereIn('department_id', $this->church->departments()->pluck('id')),
				fn(Builder $builder) => $builder->whereIn('department_id', $this->departments->pluck('id')),
			)
			->get(static::COLUMNS);
	}


	public function getUserFromImpactFamilies(): EloquentCollection
	{
		return User::query()
			->when(
				$this->impactFamilies->contains("activityable_id", "*"),
				fn(Builder $builder) => $builder->whereIn('impact_family_id', $this->church->impactFamilies()->pluck('id')),
				fn(Builder $builder) => $builder->whereIn('impact_family_id', $this->impactFamilies->pluck('id')),
			)
			->get(static::COLUMNS);
	}
}
