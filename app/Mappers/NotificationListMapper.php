<?php

namespace App\Mappers;

use Illuminate\Support\Collection;

final class NotificationListMapper
{
	public readonly Collection $dailyNotifications;

	public function __construct(Collection $notifications, string $locale)
	{
		$this->dailyNotifications = $notifications->map(function ($notificationsPerDay, $day) use ($locale) {
			return new NotificationPerDay($day, $notificationsPerDay, $locale);
		})->values();
	}
}
