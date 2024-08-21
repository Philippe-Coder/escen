<?php

namespace App\Enums;

use App\Traits\EnumToolsTrait;

enum GenderEnum: string
{

	use EnumToolsTrait;

	case MALE = "Masculin";

	case FEMALE = "Féminin";
}
