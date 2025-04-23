<?php

namespace App\Notifications\Trips;

use App\Enums\LocaleEnum;
use App\Enums\TypeTrajetEnum;
use App\Models\Activity;
use App\Notifications\FcmNotification;

/***
 * Notification de demande d'intégration à un trajet
 *
 * Elle permet de notifier l'utilisateur qu'un autre voudrait réserver des places chez lui
 */
class TripIntegrationRequestNotification extends FcmNotification
{
	public function __construct(
		private readonly string         $giver,
		private readonly string         $places,
		private readonly string         $appliquant,
		private readonly Activity       $activity,
		private readonly TypeTrajetEnum $type,
		private readonly LocaleEnum     $giverLocale
	)
	{
		$this->locale = $this->giverLocale->camelLowerName();

		parent::__construct(
			__("Demande de réservation", locale: $this->locale),
			__("Nouvelle réservation reçue"),
			$this->getContent($giverLocale)
		);
	}

	private function getContent(LocaleEnum $giverLocale): string
	{
		return transformStringBasedOnTokens(
			getApiSentence('reservation-asking-message', $giverLocale),
			[
				'giver' => $this->giver,
				'places' => $this->places,
				'appliquant' => $this->appliquant,
				'type' => $this->type->translated(),
				'activity' => $this->activity->getAttribute('name'),
				'date' => formatDatetimeBasedOnLocale($this->activity->getAttribute('date'), join: true),
			]
		);
	}
}
