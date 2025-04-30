<?php

namespace App\Enums;

use App\Traits\EnumToolsTrait;

enum PaperValidationStatutEnum: string
{
	use EnumToolsTrait;

	case PENDING = "En attente";

	case ACCEPTED = "Acceptée";

	case REFUSED = "Refusée";
}
