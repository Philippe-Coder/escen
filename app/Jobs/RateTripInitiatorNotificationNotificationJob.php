<?php

namespace App\Jobs;

use App\Enums\LocaleEnum;
use App\Models\User;
use App\Notifications\FcmDirectNotification;
use Google\Exception;
use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Bus\Dispatchable;
use Illuminate\Queue\InteractsWithQueue;
use Illuminate\Queue\SerializesModels;
use Illuminate\Support\Collection;

class RateTripInitiatorNotificationNotificationJob implements ShouldQueue
{
	use Dispatchable, InteractsWithQueue, Queueable, SerializesModels;

	public function __construct(private readonly Collection $appliquants, public readonly User $initiator)
	{
	}

	/**
	 * @throws Exception
	 */
	public function handle(): void
	{
		$this->appliquants->each(function (User $appliquant) {
			(new FcmDirectNotification(
				title: __("Fin de trajet"),
				body: $this->getContent($appliquant->locale, $appliquant->getFullName()),
				deviceTokens: $appliquant->getDeviceTokens()
			))->send();
		});
	}

	private function getContent(LocaleEnum $appliquantLocale, string $appliquantFullName): string
	{
		return getSentence('rate-initiator', $appliquantLocale)
			->replace(':appliquant', $appliquantFullName)
			->replace(':initiator', $this->initiator->getFullName());
	}
}
