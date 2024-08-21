<?php

namespace App\Enums;

use App\Traits\EnumToolsTrait;

enum LocaleEnum: string
{

	use EnumToolsTrait;

	case FR = "Français";

	case EN = "English";

	public static function getLocaleFile(self $case): string
	{
		if ($case === LocaleEnum::EN)
			return $case->value;
		return 'French';
	}

	public static function tryFromAppLocale(string $locale): null|self
	{
		return $locale === 'en' ? self::EN : self::FR;
	}
}
