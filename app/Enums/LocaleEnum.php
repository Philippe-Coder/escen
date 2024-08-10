<?php

namespace App\Enums;

use App\Traits\EnumValuesTrait;

enum LocaleEnum: string
{

	use EnumValuesTrait;

	case FR = "Français";

	case EN = "English";
}
