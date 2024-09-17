<?php

namespace App\Notifications\Validations\Users;

use App\Enums\LocaleEnum;
use Illuminate\Bus\Queueable;
use Illuminate\Notifications\Notification;

class NewAccountToValidateNotification extends Notification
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
			'title' => __("Nouvelle identité à valider"),
			'content' => $this->generateContent(),
			'url' => route('users.show-verification', $this->slug)
		];
	}

	private function generateContent(): string
	{
		return getApiSentence('new-account-to-validate', LocaleEnum::tryFromAppLocale(app()->getLocale()))
			->replace(':fullName', $this->fullName);
	}
}
