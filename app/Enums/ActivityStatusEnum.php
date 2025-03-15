<?php

namespace App\Enums;

use App\Traits\EnumToolsTrait;

enum ActivityStatusEnum: string
{

	use EnumToolsTrait;

	case COMING = 'À venir';

	case PASSED = "Passée";

	case CANCELED = "Annulée";
}
