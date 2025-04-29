<?php

namespace App\Notifications;

use App\Enums\LocaleEnum;

class VehicleUpdatedNotification extends FcmNotification
{
	public function __construct(private readonly string $vehicleData, private readonly LocaleEnum $userLocale)
	{
		parent::__construct(
			__("Mise à jour de vos documents en attente", locale: $this->userLocale->camelLowerName()),
			__("Validation en cours pour votre véhicule", locale: $this->userLocale->camelLowerName()),
			$this->getContent()
		);
	}

	private function getContent(): string
	{
		return transformStringBasedOnTokens(
			getApiSentence("vehicle-updated-notification", $this->userLocale), [
			"data" => $this->vehicleData,
		]);
	}
}
