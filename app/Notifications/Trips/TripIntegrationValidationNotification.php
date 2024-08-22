<?php

namespace App\Notifications\Trips;

use App\Enums\{DemandeStatutEnum, LocaleEnum};
use App\Notifications\FcmNotification;

/***
 * Notification de validation d'intégration à un trajet
 *
 * Elle permet de notifier l'utilisateur si sa demande de réservation a été validée ou pas
 */
class TripIntegrationValidationNotification extends FcmNotification
{
	public function __construct(
		private readonly DemandeStatutEnum $status,
		private readonly string            $appliquant,
		private readonly string            $departure,
		private readonly string            $arrival,
		private readonly string            $date,
		private readonly string            $giver,
		LocaleEnum                         $locale
	)
	{
		$this->locale = $locale->camelLowerName();

		parent::__construct(
			__("Demande de réservation", locale: $locale->camelLowerName()),
			$this->getTitle(),
			$this->getContent($locale)
		);
	}

	private function getTitle(): string
	{
		return __($this->status === DemandeStatutEnum::ACCEPTED ? "Réservation confirmée" : "Réservation déclinée", locale: $this->locale);
	}

	public function getContent(LocaleEnum $locale): string
	{
//		dd(getSentence('reservation-confirm-message', $this->locale)
//			->replace(':appliquant', $this->appliquant)
//			->replace(':departure', $this->departure)
//			->replace(':arrival', $this->arrival)
//			->replace(':date', $this->date)
//			->replace(':giver', $this->giver));
//		dd($this->status->translated($this->locale));
		return getSentence('reservation-confirm-message', $locale)
			->replace(':appliquant', $this->appliquant)
			->replace(':departure', $this->departure)
			->replace(':arrival', $this->arrival)
			->replace(':date', $this->date)
			->replace(':status', $this->status->translated($locale))
			->replace(':giver', $this->giver);
	}
}
