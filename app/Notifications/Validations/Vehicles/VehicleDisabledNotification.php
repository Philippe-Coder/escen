<?php

namespace App\Notifications\Validations\Vehicles;

use App\Models\Paper;
use App\Models\Vehicle;
use App\Notifications\FcmNotification;

class VehicleDisabledNotification extends FcmNotification
{
	public function __construct(
		Paper $paper
	)
	{
		$this->locale = $paper->identifiable->user->locale->value;

		parent::__construct(
			__("Suspension de véhicule", locale: $this->locale),
			__("Expiration de pièce et suspension de véhicule", locale: $this->locale),
			$this->getContent($paper),
		);
	}

	private function getContent(Paper $paper): string
	{
		return getApiSentence('vehicle-disabled', $paper->identifiable->user->locale)
			->replace(':fullName', $paper->identifiable->user->getFullName())
			->replace(':paper', __("la") .' ' . $paper->type->translated($paper->identifiable->user->locale))
			->replace(':vehicle', $this->getVehicleData($paper->identifiable));
	}

	private function getVehicleData(Vehicle $vehicle): string
	{
		return $vehicle->getAttribute("brand")
			. ' ' . $vehicle->getAttribute('model')
			. ' ' . __("immatriculé") . ' ' . $vehicle->getAttribute("immatriculation");
	}
}
