<?php

namespace App\Enums;

use App\Traits\EnumToolsTrait;

enum ProgramTypeEnum: string
{
	use EnumToolsTrait;

	case ORDINARY = 'Programme ordinaire';

	case EXTRAORDINARY = 'Programme extraordinaire';
}
