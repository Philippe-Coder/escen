<?php

namespace App\Notifications\Validations\Vehicles;

use App\Enums\LocaleEnum;
use App\Enums\PaperEnum;
use App\Notifications\FcmNotification;

class PaperValidatedNotification extends FcmNotification
{
	/**
	 * Initialise une notification indiquant qu'un véhicule a été vérifié.
	 *
	 * @param PaperEnum $paper
	 * @param string $vehicleData
	 * @param LocaleEnum $userLocale
	 */
	public function __construct(private readonly PaperEnum $paper, private readonly string $vehicleData, private readonly LocaleEnum $userLocale)
	{
		$this->locale = $this->userLocale->camelLowerName();

		$translatedPaper = $this->paper->translated();

		if ($this->userLocale === LocaleEnum::FR) {
			$translatedPaper = "La $translatedPaper";
		}

		parent::__construct(
			__('Validation de pièces de véhicule', locale: $this->locale), // Le titre de la notification, localisé.
			__("Papier de véhicule validé avec succès", ['paper' => $translatedPaper], $this->locale),   // Corps de la notification généré dynamiquement.
			$this->getContent()  // Contenu additionnel généré dynamiquement.
		);
	}

	public function getContent(): string
	{
		return transformStringBasedOnTokens(
			getApiSentence("paper-verified-notification-content", $this->userLocale), [
				'paper' => $this->paper->translated(),
				'vehicle' => $this->vehicleData,
			]
		);
	}
}
