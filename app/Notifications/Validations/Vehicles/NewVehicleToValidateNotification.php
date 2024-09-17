<?php

namespace App\Notifications\Validations\Vehicles;

use App\Enums\{GenderEnum, LocaleEnum};
use Illuminate\Bus\Queueable;
use Illuminate\Notifications\Notification;

class NewVehicleToValidateNotification extends Notification
{
	use Queueable;

	public function __construct(
		private readonly string     $fullName,
		private readonly string     $slug,
		private readonly LocaleEnum $localeEnum,
	)
	{
	}

	public function via(object $notifiable): array
	{
		return ['database'];
	}

	public function toDatabase(object $notifiable): array
	{
		return [
			'title' => __("Nouveaux papiers de véhicule à valider"),
			'content' => $this->generateContent(),
			'url' => route('vehicles.show-verification', $this->slug)
		];
	}

	private function generateContent(): string
	{
		return getApiSentence('new-vehicle-to-validate', LocaleEnum::tryFromAppLocale(app()->getLocale()))
			->replace(':fullName', $this->fullName);
	}
}
