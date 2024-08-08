<?php

namespace App\Enums;

use App\Traits\EnumValuesTrait;

enum ProgramTypeEnum: string
{
	use EnumValuesTrait;

	case ORDINARY = 'Programme ordinaire';

	case EXTRAORDINARY = 'Programme extraordinaire';
}
