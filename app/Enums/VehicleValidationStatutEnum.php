<?php

namespace App\Enums;

use App\Traits\EnumValuesTrait;

enum VehicleValidationStatutEnum: string
{
    use EnumValuesTrait;

    case PENDING = "En attente";

    case ACCEPTED = "Acceptée";

    case TEMPORALLY_REFUSED = "En attente de corrections";

    case REFUSED = "Catégoriquement Refusée";

    case BANED = "Bani";
}
