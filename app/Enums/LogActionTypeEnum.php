<?php

namespace App\Enums;

use App\Traits\EnumToolsTrait;

enum LogActionTypeEnum: string
{
	use EnumToolsTrait;

	case CREATE = 'Création';

	case UPDATE = 'Modification';

	case DELETE = 'Suppression';

	case UNAUTHORIZED_ACTION = 'Action non autorisée';

	case OTHERS = 'Autre';

	public function color(): string
	{
		return match ($this) {
			LogActionTypeEnum::CREATE => 'bg-green-800',
			LogActionTypeEnum::UPDATE => 'bg-yellow-800',
			LogActionTypeEnum::DELETE, LogActionTypeEnum::UNAUTHORIZED_ACTION => 'bg-red-800',
			LogActionTypeEnum::OTHERS => 'bg-blue-800',
		};
	}
}
