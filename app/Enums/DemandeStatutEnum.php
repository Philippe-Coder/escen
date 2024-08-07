<?php

namespace App\Enums;

use App\Traits\EnumValuesTrait;

enum DemandeStatutEnum: string
{
	use EnumValuesTrait;

	case PENDING = 'En attente';
	case ACCEPTED = 'Acceptée';
	case REFUSED = 'Refusée';
}
