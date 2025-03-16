<?php

namespace App\Enums;

use App\Traits\EnumToolsTrait;

enum DeletedDataEnum: string
{

	use EnumToolsTrait;

	case FR_DELETED_DATA = "Données supprimée";

	case EN_DELETED_DATA = "Deleted data";
}
