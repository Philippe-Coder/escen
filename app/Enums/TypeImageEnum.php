<?php

namespace App\Enums;

use App\Traits\EnumToolsTrait;

enum TypeImageEnum: string
{

	use EnumToolsTrait;

	case IMAGE = 'default';

	case PERMIS_RECTO = 'Permis Recto';

	case PERMIS_VERSO = 'Permis Verso';

	case CNI_RECTO = 'CNI Recto';

	case CNI_VERSO = 'CNI Verso';

	// Supplément
	case CARTE_GRISE = 'Carte grise';

	case ASSURANCE = 'Assurance';

	case TVM = 'Taxe sur les Véhicules à moteur';

	case CNI = 'CNI';

	case DRIVER_LICENSE = 'Permis de conduire';

	case VISITE_TECHNIQUE = 'Visite Technique';
}
