<?php

namespace App\Notifications\Trips;

use App\Enums\{DemandeStatutEnum, LocaleEnum, TypeTrajetEnum};
use App\Notifications\FcmNotification;
use Carbon\Carbon;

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
		private readonly TypeTrajetEnum    $type,
		private readonly string            $activity,
		private readonly Carbon            $date,
		private readonly string            $giver,
		LocaleEnum                         $locale,
		private readonly ?string           $reason,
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

	private function getContent(LocaleEnum $locale): string
	{
		app()->setLocale($locale->camelLowerName());
		$content = getApiSentence('reservation-confirm-message', $locale)
			->replace(':appliquant', $this->appliquant)
			->replace(':type', $this->type->translated($locale))
			->replace(':activity', $this->activity)
			->replace(':date', formatDatetimeBasedOnLocale($this->date))
			->replace(':status', $this->status->translated($locale))
			->replace(':giver', $this->giver);

		if ($this->reason) {
			$content .= getApiSentence("reservation-rejection-reason", $locale)
				->replace(':reason', $this->reason);
		}

		return $content;
	}
}
