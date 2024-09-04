<?php

namespace App\Enums;

use App\Traits\EnumToolsTrait;

enum ActivityScopesEnum: string
{

	use EnumToolsTrait;

	case CHURCH = "Toute l'église";

	case DEPARTMENT = "Un département";

	case IMPACT_FAMILIES = "Une Famille d'Impact";
}
