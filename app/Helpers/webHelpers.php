<?php

use Illuminate\Notifications\DatabaseNotification;
use Illuminate\Notifications\DatabaseNotificationCollection;

if (!function_exists('getUserFormatedNotifications')) {
	function getUserFormatedNotifications(): DatabaseNotificationCollection
	{
		/**
		 * @var DatabaseNotificationCollection $notifications
		 */
		$notifications = request()->user()->unreadNotifications()->get(['id', 'data', 'created_at', 'read_at'])->
		map(fn(DatabaseNotification $notification) => $notification->setAttribute('date', $notification->getAttribute('created_at')->format('Y-m-d')
		))->groupBy('date');
		return ($notifications);
	}
}
