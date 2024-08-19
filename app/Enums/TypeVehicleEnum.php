<?php

namespace App\Enums;

use App\Traits\EnumValuesTrait;

enum TypeVehicleEnum: string
{

	use EnumValuesTrait;

	case VOITURE = 'Voiture';

	case MOTO = 'Moto';

	case TRICYCLE = 'Tricycle';

	case BUS = 'Bus';

	public function getImage(): string
	{
		return "images/vehicle-type/" . $this->camelLowerName() . '.jpg';
	}
}
