<?php

namespace App\Enums;

use App\Traits\EnumToolsTrait;
use Illuminate\Support\Collection;

enum TypeImageEnum: string
{

	use EnumToolsTrait;

	case IMAGE = 'default';

	case PERMIS_RECTO = 'Permis Recto';

	case PERMIS_VERSO = 'Permis Verso';

	case CNI_RECTO = 'CNI Recto';

	case CNI_VERSO = 'CNI Verso';

	case CARTE_GRISE = 'Carte grise';

	case ASSURANCE = "Assurance";

	case TVM = "Taxe sur les Véhicules à moteur";

	case VISITE_TECHNIQUE = "Visite technique";

	/*	public static function getRules(Collection|array $cases): array
		{
			$rules = [];

			foreach ($cases as $case) {
				$rules[$case->camelLowerName()] = ['required', 'image', 'mimes:jpeg,png,jpg', 'max:5120'];
			}

			return $rules;
		}*/
}
