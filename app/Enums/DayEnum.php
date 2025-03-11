<?php

namespace App\Enums;

use App\Traits\EnumToolsTrait;

enum DayEnum: int
{
	use EnumToolsTrait;

	case SUNDAY = 0;
	case MONDAY = 1;
	case TUESDAY = 2;
	case WEDNESDAY = 3;
	case THURSDAY = 4;
	case FRIDAY = 5;
	case SATURDAY = 6;

	public function getName(): string
	{
		return match($this) {
			self::SUNDAY => __('Dimanche'),
			self::MONDAY => __('Lundi'),
			self::TUESDAY => __('Mardi'),
			self::WEDNESDAY => __('Mercredi'),
			self::THURSDAY => __('Jeudi'),
			self::FRIDAY => __('Vendredi'),
			self::SATURDAY => __('Samedi'),
		};
	}
}
