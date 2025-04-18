<?php

use App\Models\{User, Vehicle};
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Support\Collection;

if (!function_exists('getUserFormatedNotifications')) {
	function getUserFormatedNotifications(): Collection
	{
		$collection = new Collection();
		$collection->push(...Vehicle::query()
			->whereNull('validated_at')
			->whereRelation('user', fn(Builder $builder) => $builder
				->where('department_id', request()->user()->administeredDepartment?->id)
				->orWhere('impact_family_id', request()->user()->administeredImpactFamily?->id)
			)
			->get()->each(
				fn(Vehicle $vehicle) => $vehicle->setAttribute('url', route('vehicles.show-verification', $vehicle))
					->setAttribute('title', __('Nouveau véhicule à valider'))
					->setAttribute('date', $vehicle->getAttribute('created_at')->format('Y-m-d'))
					->setAttribute('content', $vehicle->getAttribute('type')->value . ' ' . $vehicle->getAttribute('brand') . ' ' . $vehicle->getAttribute('model'))
					->setAttribute('icon', 'fa-car-side')
			))->push(... User::query()
			->whereNull('validated_at')
			->where(fn($builder) => $builder
				->where('department_id', request()->user()->administeredDepartment?->id)
				->orWhere('impact_family_id', request()->user()->administeredImpactFamily?->id)
			)
			->get()->each(
				fn(User $user) => $user->setAttribute('url', route('users.show-verification', $user))
					->setAttribute('title', __("Nouveau compte d'utilisateur à valider"))
					->setAttribute('date', $user->getAttribute('created_at')->format('Y-m-d'))
					->setAttribute('content', $user->getFullName())
					->setAttribute('icon', 'fa-user-alt')
			));
		$collection->sortByDesc('date')->groupBy('date');
		return $collection;
	}
}
