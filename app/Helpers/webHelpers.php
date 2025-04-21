<?php

use App\Enums\TypeRoleEnum;
use App\Models\{Activity, User, Vehicle};
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Support\Collection;

if (!function_exists('getUserFormatedNotifications')) {
	function getUserFormatedNotifications(): Collection
	{
		$collection = new Collection();

		$vehicles = Vehicle::query()
			->whereNull('validated_at')
			->whereRelation('user', fn(Builder $builder) => $builder
				->where('department_id', request()->user()->administeredDepartment?->id)
				->orWhere('impact_family_id', request()->user()->administeredImpactFamily?->id)
				->when(
					auth()->user()->role->isAbove(TypeRoleEnum::ADMIN),
					fn($builder) => $builder->orWhere('church_id', auth()->user()->church_id)
				)
			)
			->get()
			->each(
				fn(Vehicle $vehicle) => $vehicle->setAttribute('url', route('vehicles.show-verification', $vehicle))
					->setAttribute('title', __('Nouveau véhicule à valider'))
					->setAttribute('date', $vehicle->getAttribute('created_at')->format('Y-m-d'))
					->setAttribute('content', $vehicle->getAttribute('type')->value . ' ' . $vehicle->getAttribute('brand') . ' ' . $vehicle->getAttribute('model'))
					->setAttribute('icon', 'fa-car-side')
			);

		$users = User::query()
			->with('profilePictureInstance')
			->whereNull('validated_at')
			->where(fn($builder) => $builder
				->where('department_id', request()->user()->administeredDepartment?->id)
				->orWhere('impact_family_id', request()->user()->administeredImpactFamily?->id)
				->when(
					auth()->user()->role->isAbove(TypeRoleEnum::ADMIN),
					fn($builder) => $builder->where("church_id", auth()->user()->church_id)
				)
			)
			->get()
			->each(
				fn(User $user) => $user->setAttribute('url', route('users.show-verification', $user))
					->setAttribute('title', __("Nouveau compte d'utilisateur à valider"))
					->setAttribute('date', $user->getAttribute('created_at')->format('Y-m-d'))
					->setAttribute('content', $user->getFullName())
					->setAttribute('icon', 'fa-user-alt')
					->setAttribute('imagePath', $user->profilePictureInstance?->image_path)
			);

		$activity = collect();

		if (auth()->user()->role->isAbove(TypeRoleEnum::ADMIN)) {
			$activities = Activity::query()
				->with('image')
				->whereNull('published_by')
				->whereNull('published_at')
				->get()
				->each(function (Activity $activity) {
					$activity->setAttribute('imagePath', $activity->image?->image_path)
						->setAttribute('url', route('activities.show', $activity))
						->setAttribute('title', __('Nouvelle activité à publier'))
						->setAttribute('date', $activity->getAttribute('created_at')->format('Y-m-d'))
						->setAttribute('content', $activity->name)
						->setAttribute('icon', 'fa-user-alt');
				});
		}

		$collection->push(... $vehicles)->push(... $users)->push(... $activities);
		$collection->sortBy('date')->groupBy('date');
		return $collection;
	}
}
