<?php

namespace App\Notifications\Trips;

use App\Enums\{GenderEnum, LocaleEnum, TypeTrajetEnum};
use App\Models\Activity;
use App\Notifications\FcmNotification;

/***
 * Notification d'annulation d'une réservation
 *
 * Elle permet de notifier l'initiateur du trajet si quelqu'un se retire
 */
class ReservationCanceledNotification extends FcmNotification
{
	public function __construct(
		LocaleEnum                      $locale,
		private readonly string         $appliquant,
		private readonly GenderEnum     $appliquantGender,
		private readonly string         $initiator,
		private readonly TypeTrajetEnum $type,
		private readonly Activity       $activity,
	)
	{
		$this->locale = $locale->camelLowerName();

		parent::__construct(
			__("Annulation de réservation", locale: $this->locale),
			getSentence("canceling-reservation-message-body", locale: $locale)->replace(':appliquant', $this->appliquant),
			$this->getContent($locale)
		);
	}

	public function getContent(LocaleEnum $locale): string
	{
		app()->setLocale($this->locale);

		return getApiSentence('canceling-reservation-message-content', $locale)
			->replace(':initiator', $this->initiator)
			->replace(':appliquant', $this->appliquant)
			->replace(':retired', __($this->appliquantGender === GenderEnum::MALE ? "retiré" : "retirée", locale: $this->locale))
			->replace(':type', $this->type->translated($locale))
			->replace(':activity', $this->activity->getAttribute("name"))
			->replace(':date', formatDateBasedOnLocale($this->activity->getAttribute("date")));
	}
}
