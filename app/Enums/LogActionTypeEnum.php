<?php

namespace App\Enums;

use App\Traits\EnumToolsTrait;

enum LogActionTypeEnum: string
{
	use EnumToolsTrait;

	case CREATE = 'Création';
	case UPDATE = 'Modification';

	case DELETE = 'Suppression';
}
