<?php

namespace App\Enums;

use App\Traits\EnumToolsTrait;
use Illuminate\Support\Collection;

enum PaperEnum: string
{
	use EnumToolsTrait;

	case CARTE_GRISE = 'Carte grise';

	case ASSURANCE = "Assurance";

	case TVM = "Taxe sur les Véhicules à moteur";

	case CNI = "CNI";

	case DRIVER_LICENSE = "Permis de conduire";

	public static function getRules(Collection|array $cases = [0, 1, 2, 3, 4]): array
	{
		$rules = [];

		foreach ($cases as $case) {
			$rules[$case->camelLowerName()] = ['required', 'image', 'mimes:jpeg,png,jpg', 'max:5120'];
		}

		return $rules;
	}
}
