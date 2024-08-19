<?php

namespace App\Enums;

use App\Traits\EnumValuesTrait;

enum TypeImageEnum: string
{

	use EnumValuesTrait;

	case IMAGE = 'default';

	case PERMIS = 'Permis';

	case CNI = 'CNI';

	case CARTE_GRISE = 'Carte grise';

	case ASSURANCE = "Assurance";

	case TVM = "Taxe sur les Véhicules à moteur";

	public static function getRules(): array
	{
		$rules = [];

		foreach (self::cases() as $case) {
			$rules[str($case->name)->lower()->camel()->toString()] = ['required', 'image', 'mimes:jpeg,png,jpg', 'max:5120'];
		}

		return $rules;
	}
}
