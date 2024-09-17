<?php

namespace App\Notifications\Trips;

use App\Enums\LocaleEnum;
use App\Models\Trajet;
use App\Notifications\FcmNotification;

/***
 * Notification d'annulation d'une réservation
 *
 * Elle permet de notifier l'initiateur du trajet si quelqu'un se retire
 */
class TripDeletedOrCanceledNotification extends FcmNotification
{
	public function __construct(
		LocaleEnum              $locale,
		private readonly string $appliquant,
		private readonly Trajet $trajet,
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

		return getApiSentence('trip-deleting-or-canceling', $locale)
			->replace(':appliquant', $this->appliquant)
			->replace(':initiator', $this->trajet->initiator->getFullName())
			->replace(':type', $this->trajet->type->translated($locale))
			->replace(':activity', $this->trajet->activity->getAttribute("name"))
			->replace(':date', formatDatetimeBasedOnLocale($this->trajet->getAttribute('departure_time')));
	}
}
