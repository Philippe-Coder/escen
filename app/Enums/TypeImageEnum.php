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
}
