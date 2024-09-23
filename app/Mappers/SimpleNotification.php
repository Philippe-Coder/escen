<?php

namespace App\Mappers;

use Carbon\Carbon;

final class SimpleNotification
{
	public string $date;

	public string $formattedDate;

	public readonly string $slug;

	public readonly bool $isRead;

	public NotificationDataMapper $data;

	public function __construct(Carbon $createdAt, array $data, string $slug, bool $isRead, string $locale)
	{
		setAppLocaleForUser($locale);

		$this->slug = $slug;
		$this->isRead = $isRead;
		$this->data = new NotificationDataMapper($data);
		$this->date = formatDateForApi($createdAt); // Le format yyyy-mm-ddTH : i : s pour le formatage avec dart

		if ($createdAt->isCurrentMinute()) {
			$this->formattedDate = __("À l'instant");
		} elseif ($createdAt->isCurrentHour() && !$createdAt->isCurrentMinute()) {
			$this->formattedDate = $this->formatMinute($createdAt->diffInMinutes(), $locale);
		} else
			$this->formattedDate = formatTimeBasedOnLocale($createdAt);
	}

	private function formatMinute(int $duration, string $locale): string
	{
		if ($locale === 'en') {
			return $duration . " minutes ago";
		}
		return "Il y a " . $duration . " minutes";
	}
}
