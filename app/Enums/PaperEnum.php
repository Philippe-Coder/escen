<?php

namespace App\Enums;

use App\Traits\EnumToolsTrait;

enum PaperEnum: string
{
	use EnumToolsTrait;

	case IMAGE = 'default';

	case CARTE_GRISE = 'Carte grise';

	case ASSURANCE = "Assurance";

	case TVM = "Taxe sur les Véhicules à moteur";

	case CNI = "CNI";

	case DRIVER_LICENSE = "Permis de conduire";

	case VISITE_TECHNIQUE = "Visite Technique";

	/**
	 * @param iterable<array-key, self> $cases
	 * @param string $isRequired
	 * @return array
	 */
	public static function getRules(iterable $cases, string $isRequired = 'required'): array
	{
		$rules = [];

		foreach ($cases as $case) {
			$rules[$case->camelLowerName()] = [$isRequired, 'image', 'mimes:jpeg,png,jpg', 'max:5120'];
		}

		return $rules;
	}
}
