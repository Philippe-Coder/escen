<?php

namespace App\Notifications;

use App\Enums\LocaleEnum;
use Illuminate\Bus\Queueable;

class NotifyOtherInitiatorThatAnAppliquantHasBeenAccepted extends FcmNotification
{
	use Queueable;

	public function __construct(
		private readonly string     $initiator,
		private readonly string     $appliquant,
		private readonly string     $activityName,
		private readonly LocaleEnum $initiatorLocale
	)
	{
		parent::__construct(
			__("Annulation"),
			$this->appliquant . "Vient de se retirer",
			$this->getSentence($this->initiatorLocale)
		);
	}

	private function getSentence(LocaleEnum $initiatorLocale): string
	{
		return getApiSentence('appliquant-has-been-accepted', $initiatorLocale)
			->replace(':initiator', $this->initiator)
			->replace(':appliquant', $this->appliquant)
			->replace(':activity', $this->activityName);
	}
}
