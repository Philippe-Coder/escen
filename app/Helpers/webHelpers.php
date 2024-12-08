<?php

use App\Models\{User, Vehicle};
use Illuminate\Support\Collection;

if (!function_exists('getUserFormatedNotifications')) {
	function getUserFormatedNotifications(): Collection
	{
		$collection = new Collection();
		$collection->push(...Vehicle::query()->get()->each(
			fn(Vehicle $vehicle) => $vehicle->setAttribute('url', route('vehicles.show', $vehicle))
				->setAttribute('title', __('Nouveau véhicule à valider'))
				->setAttribute('date', $vehicle->getAttribute('created_at')->format('Y-m-d'))
				->setAttribute('content', $vehicle->getAttribute('type')->value . ' ' . $vehicle->getAttribute('brand') . ' ' . $vehicle->getAttribute('model'))
				->setAttribute('icon', 'fa-car-side')
		))->push(... User::query()->get()->each(
			fn(User $user) => $user->setAttribute('url', route('users.show', $user))
				->setAttribute('title', __("Nouveau compte d'utilisateur à valider"))
				->setAttribute('date', $user->getAttribute('created_at')->format('Y-m-d'))
				->setAttribute('content', $user->getFullName())
				->setAttribute('icon', 'fa-user-alt')
		));
		$collection->sortByDesc('date')->groupBy('date');
		return $collection;
	}
}
