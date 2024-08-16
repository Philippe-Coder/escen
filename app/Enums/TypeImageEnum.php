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
}
