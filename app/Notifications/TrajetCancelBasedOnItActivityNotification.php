<?php

namespace App\Notifications;

use App\Enums\LocaleEnum;
use Carbon\Carbon;

class TrajetCancelBasedOnItActivityNotification extends FcmNotification
{
	public function __construct(private readonly string $activityName, private readonly Carbon $activityDate, private readonly LocaleEnum $userLocale, private readonly bool $isInitiator = false)
	{
		$this->locale = $this->userLocale->value;
		parent::__construct(
			__("Annulation du trajet", locale: $userLocale->value),
			__("Activité annulée", locale:  $userLocale->value),
			$this->makeSentence()
		);
	}

	final function makeSentence(): string
	{
		app()->setLocale($this->locale);
		return transformStringBasedOnTokens(
			getSentence(
				$this->isInitiator ? "trip-cancelled-by-activity-for-initiator" : "trip-cancelled-by-activity-for-appliquant", $this->userLocale
			), [
				'activity' => $this->activityName,
				'startDateTime' => formatDatetimeBasedOnLocale($this->activityDate)
			]
		);

	}
}
