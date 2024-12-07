<?php

use App\Models\{User, Vehicle};
use Illuminate\Support\Collection;

if (!function_exists('getUserFormatedNotifications')) {
	function getUserFormatedNotifications(): Collection
	{
//		/**
//		 * @var DatabaseNotificationCollection $notifications
//		 */
//		$notifications = request()->user()->unreadNotifications()->get(['id', 'data', 'created_at', 'read_at'])->
//		map(fn(DatabaseNotification $notification) => $notification->setAttribute('date', $notification->getAttribute('created_at')->format('Y-m-d')
//		))->groupBy('date');
//		return ($notifications);

		return collect([
			'vehicles' => Vehicle::query()->get(),
			'accounts' => User::query()->get(),
		]);
	}
}
