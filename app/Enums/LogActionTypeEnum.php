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
			LogActionTypeEnum::CREATE => 'success',
			LogActionTypeEnum::UPDATE => 'warning',
			LogActionTypeEnum::DELETE, LogActionTypeEnum::UNAUTHORIZED_ACTION => 'danger',
			LogActionTypeEnum::OTHERS => 'info',
		};
	}
}
