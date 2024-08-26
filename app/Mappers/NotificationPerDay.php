<?php

namespace App\Mappers;

use Carbon\Carbon;
use Illuminate\Support\Collection;

final class NotificationPerDay
{
	public string $date;

	public Collection $notifications;

	public function __construct(string $date, Collection $notifications, $locale)
	{
		if (($date = Carbon::make($date))->isToday()) {
			$this->date = __("Aujourd'hui", locale: $locale);
		} elseif ($date->isYesterday()) {
			$this->date = __("Hier", locale: $locale);
		} else {
			$this->date = $date->translatedFormat('dS M Y');
		}

		$this->notifications = $notifications->map(function ($notification) use ($locale) {
			return new SimpleNotification($notification->created_at, $notification->data, $notification->slug, !is_null($notification->read_at), $locale);
		});
	}
}