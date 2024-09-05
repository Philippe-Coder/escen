<?php

namespace App\Enums;

use App\Traits\EnumToolsTrait;

enum PaperEnum: string
{
	use EnumToolsTrait;

	case CARTE_GRISE = 'Carte grise';

	case ASSURANCE = "Assurance";

	case TVM = "Taxe sur les Véhicules à moteur";

	case CNI = "CNI";

	case DRIVER_LICENSE = "Permis de conduire";

	case VISITE_TECHNIQUE = "Visite Technique";

	/**
	 * @param iterable<array-key, self> $cases
	 * @return array
	 */
	public static function getRules(iterable $cases): array
	{
		$rules = [];

		foreach ($cases as $case) {
			$rules[$case->camelLowerName()] = ['required', 'image', 'mimes:jpeg,png,jpg', 'max:5120'];
		}

		return $rules;
	}
}
