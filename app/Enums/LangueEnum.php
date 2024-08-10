<?php

namespace App\Enums;

use App\Traits\EnumValuesTrait;

enum LangueEnum: string
{

	use EnumValuesTrait;

	case FR = "Français";

	case EN = "English";
}
