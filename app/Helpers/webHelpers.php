<?php

use App\Enums\ActivityStatusEnum;
use App\Enums\LocaleEnum;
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
				function (Vehicle $vehicle) {

					if(app()->getLocale() === LocaleEnum::FR->camelLowerName()) {
						$content = "$vehicle->fullInformations de {$vehicle->user->getFullName()}";
					} else {
						$content = "{$vehicle->user->getFullName()}'s $vehicle->fullInformations";
					}

					$vehicle->setAttribute('url', route('vehicles.show-verification', $vehicle))
						->setAttribute('title', __('Nouveau véhicule à valider'))
						->setAttribute('date', $vehicle->getAttribute('created_at')->format('Y-m-d'))
						->setAttribute('content', $content)
						->setAttribute('imagePath', $vehicle->image?->image_path)
						->setAttribute('icon', 'fa-car-side');
		}
			);

		$users = User::query()
			->with('profilePictureInstance')
			->whereNull('validated_at')
			->where(fn($builder) => $builder
				->orWhere('department_id', request()->user()->administeredDepartment?->id ?? uniqid())
				->orWhere('impact_family_id', request()->user()->administeredImpactFamily?->id ?? uniqid())
				->when(
					auth()->user()->role->isAbove(TypeRoleEnum::ADMIN),
					fn($builder) => $builder->where(
						'church_id',
						auth()->user()->current_church ?? auth()->user()->church_id ?? uniqid()
					)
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
				->where('status', ActivityStatusEnum::COMING)
				->get()
				->each(function (Activity $activity) {
					$activity->setAttribute('imagePath', $activity->image?->image_path)
						->setAttribute('url', route('activities.un-validated') .  "#" . str($activity->name)->slug("_"))
						->setAttribute('title', __('Nouvelle activité à publier'))
						->setAttribute('date', $activity->getAttribute('created_at')->format('Y-m-d'))
						->setAttribute('content', $activity->name)
						->setAttribute('icon', 'fa-user-alt');
				});
		}

		$collection->push(... $vehicles)->push(... $users)->push(... $activities);
//		dd($collection->sortBy('date', descending: true)->groupBy('date'));

		return $collection->sortBy('date', descending: true)->groupBy('date');
	}
}
