<?php

namespace App\Enums;

use App\Traits\EnumValuesTrait;

enum LocaleEnum: string
{

	use EnumValuesTrait;

	case FR = "Français";

	case EN = "English";

	public static function getLocaleFile(self $case): string
	{
		if ($case === LocaleEnum::EN)
			return $case->value;
		return 'French';
	}
}
