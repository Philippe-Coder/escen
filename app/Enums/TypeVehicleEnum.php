<?php

namespace App\Enums;

use App\Traits\EnumToolsTrait;

enum TypeVehicleEnum: string
{

	use EnumToolsTrait;

	case VOITURE = 'Voiture';

	case MOTO = 'Moto';

	case TRICYCLE = 'Tricycle';

	case BUS = 'Bus';

	public function getImage(): string
	{
		return "images/vehicle-type/" . $this->camelLowerName() . '.jpg';
	}
}
