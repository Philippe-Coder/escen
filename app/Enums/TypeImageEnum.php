<?php

namespace App\Enums;

use App\Traits\EnumToolsTrait;
use Illuminate\Support\Stringable;

enum TypeImageEnum: string
{

	use EnumToolsTrait;

	case IMAGE = 'default';

	case PERMIS_RECTO = 'Permis Recto';

	case PERMIS_VERSO = 'Permis Verso';

	case CNI_RECTO = 'CNI Recto';

	case CNI_VERSO = 'CNI Verso';

	case CARTE_GRISE_RECTO = 'Carte grise Recto';

	case CARTE_GRISE_VERSO = 'Carte grise Verso';

	case ASSURANCE_RECTO = "Assurance recto";

	case ASSURANCE_VERSO = "Assurance Verso";

	case TVM_RECTO = "Taxe sur les Véhicules à moteur recto";

	case TVM_VERSO = "Taxe sur les Véhicules à moteur Verso";

	public function slugged(): string
	{
		return str($this->name)->slug('_')->toString();
	}
}
