<?php

namespace App\Enums;

use App\Traits\EnumToolsTrait;

enum TripStatutEnum: string
{
	use EnumToolsTrait;

	case PENDING = 'En attente'; //0

	case STARTED = 'En cours'; //1

	case ENDED = 'Terminé'; //2

	case CANCELED = "Annulé"; //3

	public function getColor(): string
	{
		return match ($this) {
			self::PENDING => 'warning',
			self::STARTED => 'info',
			self::ENDED => 'success',
			self::CANCELED => 'danger',
		};
	}
}
