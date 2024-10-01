<?php

namespace App\Notifications\Trips;

use App\Enums\LocaleEnum;
use App\Notifications\FcmNotification;

class RateTripInitiatorNotification extends FcmNotification
{
	public function __construct(
		private readonly LocaleEnum $appliquantLocale,
		private readonly string     $appliquant,
		private readonly string     $initiator,
	)
	{
		$this->locale = $this->appliquantLocale->camelLowerName();

		parent::__construct(
			__("Annulation de réservation", locale: $this->locale),
			getSentence("canceling-reservation-message-body", locale: $this->appliquantLocale)->replace(':appliquant', $this->appliquant),
			$this->getContent($this->appliquantLocale)
		);
	}

	public function getContent(LocaleEnum $locale): string
	{
		app()->setLocale($this->locale);

		return getApiSentence('rate-initiator', $locale)
			->replace(':appliquant', $this->appliquant)
			->replace(':initiator', $this->initiator);
	}
}
