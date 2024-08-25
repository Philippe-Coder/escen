<?php

namespace App\Enums;

use App\Traits\EnumToolsTrait;

enum TypeImageEnum: string
{

	use EnumToolsTrait;

	case IMAGE = 'default';

	case PERMIS = 'Permis';

	case CNI = 'CNI';

	case CARTE_GRISE = 'Carte grise';

	case ASSURANCE = "Assurance";

	case TVM = "Taxe sur les Véhicules à moteur";

	public static function getRules(): array
	{
		$rules = [];

		foreach (self::only([0, 3, 4, 5]) as $case) {
			$rules[str($case->name)->lower()->camel()->toString()] = ['required', 'image', 'mimes:jpeg,png,jpg', 'max:5120'];
		}

		return $rules;
	}
}
