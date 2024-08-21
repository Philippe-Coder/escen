<?php

namespace App\Enums;

use App\Traits\EnumToolsTrait;

enum VehicleValidationStatutEnum: string
{
	use EnumToolsTrait;

	case PENDING = "En attente";

	case ACCEPTED = "Acceptée";

	case TEMPORALLY_REFUSED = "En attente de corrections";

	case REFUSED = "Catégoriquement Refusée";

	case SUSPENDED = "Suspendu";
}
