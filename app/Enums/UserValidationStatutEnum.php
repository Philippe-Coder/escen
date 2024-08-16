<?php

namespace App\Enums;

use App\Traits\EnumValuesTrait;

enum UserValidationStatutEnum: string
{
	use EnumValuesTrait;

	case PENDING = 'En attente';

	case ACCEPTED = 'Acceptée';

	case TEMPORALLY_REFUSED = 'En attente de corrections';

	case REFUSED = 'Catégoriquement Refusée';

	case BANED = 'Bani';

	public static function only(iterable|int $keys): iterable
	{
		return collect(self::cases())->only($keys);
	}
}
