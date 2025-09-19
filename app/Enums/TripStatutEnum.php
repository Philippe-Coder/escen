<?php

namespace App\Enums;

use App\Traits\EnumToolsTrait;

enum TripStatutEnum: string
{
	use EnumToolsTrait;

	case PENDING = 'En attente'; //0

	case IN_PROGRESS = 'En cours'; //1bis
	case PAUSED = 'En pause'; //1ter

	case ENDED = 'Terminé'; //2

	case CANCELED = "Annulé"; //3

	public function getColor(): string
	{
		return match ($this) {
			self::PENDING => 'warning',
			self::IN_PROGRESS => 'info',
			self::PAUSED => 'info',
			self::ENDED => 'success',
			self::CANCELED => 'danger',
		};
	}
}
