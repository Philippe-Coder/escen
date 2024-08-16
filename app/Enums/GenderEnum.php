<?php

namespace App\Enums;

use App\Traits\EnumValuesTrait;

enum GenderEnum: string
{

	use EnumValuesTrait;

	case MALE = "Masculin";

	case FEMALE = "Féminin";
}
