<?php

namespace App\Enums;

use App\Traits\EnumToolsTrait;

enum TripStatutEnum: string
{
	use EnumToolsTrait;

	case PENDING = 'En attente'; //0

	case STARTED = 'En cours'; //1

	case ENDED = 'Terminé'; //2

	case CANCELED = "Annulé"; //3
}
