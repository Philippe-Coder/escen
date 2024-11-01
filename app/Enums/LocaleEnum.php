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
		return str($locale)->lower() === 'en' ? self::EN : self::FR;
	}

	public function flag(): string
	{
		if ($this === LocaleEnum::FR) {
			return "https://upload.wikimedia.org/wikipedia/commons/c/c3/Flag_of_France.svg";
		} else {
			return "https://upload.wikimedia.org/wikipedia/en/a/a4/Flag_of_the_United_States.svg";
		}
	}
}
