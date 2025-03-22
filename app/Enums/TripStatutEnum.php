<?php

namespace App\Enums;

use App\Traits\EnumToolsTrait;

enum TripStatutEnum: string
{
	use EnumToolsTrait;

	case PENDING = 'En attente';

	case STARTED = 'En cours';

	case ENDED = 'Terminé';

	case CANCELED = "Annulé";
}
