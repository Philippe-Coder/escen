<?php

namespace App\Enums;

use App\Traits\EnumToolsTrait;

enum PaperEnum: string
{
	use EnumToolsTrait;

	case CARTE_GRISE = 'Carte grise'; // 0

	case ASSURANCE = "Assurance"; // 1

	case TVM = "Taxe sur les Véhicules à moteur"; // 2

	case CNI = "CNI"; // 3

	case DRIVER_LICENSE = "Permis de conduire"; // 4

	case VISITE_TECHNIQUE = "Visite Technique"; // 5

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
