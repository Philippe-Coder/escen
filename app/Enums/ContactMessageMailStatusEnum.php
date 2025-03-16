<?php

namespace App\Enums;

use App\Traits\EnumToolsTrait;

enum ContactMessageMailStatusEnum: string
{

	use EnumToolsTrait;

	case SUCCEED = 'Envoyé';

	case PENDING = "En cours d'envoie";

	case FAILED = "Échec d'envoie";
}
