<?php

namespace App\Enums;

use App\Traits\EnumToolsTrait;

enum VehiclePaperEnum: string
{
	use EnumToolsTrait;

	case CARTE_GRISE = 'Carte grise';

	case ASSURANCE = "Assurance";

	case TVM = "Taxe sur les Véhicules à moteur";

	public static function getRules(): array
	{
		$rules = [];

		foreach (self::all() as $case) {
			$rules[$case->camelLowerName()] = ['required', 'image', 'mimes:jpeg,png,jpg', 'max:5120'];
		}

		return $rules;
	}
}
