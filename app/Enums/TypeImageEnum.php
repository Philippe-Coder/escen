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
}
