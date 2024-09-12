<?php

namespace App\Enums;

use App\Models\{Church, Department, ImpactFamily};
use App\Traits\EnumToolsTrait;

enum ActivityScopesEnum: string
{

	use EnumToolsTrait;

	case CHURCH = Church::class;

	case DEPARTMENT = Department::class;

	case IMPACT_FAMILIES = ImpactFamily::class;

	public function asRoute($routable): string
	{
		return route($this->getRouteName(), $routable);
	}

	private function getRouteName(): string
	{
		return match ($this) {
			self::CHURCH => 'churches.show',
			self::DEPARTMENT => 'departments.show',
			self::IMPACT_FAMILIES => 'impact-families.show'
		};
	}

	public function getName(): string
	{
		return match ($this) {
			self::CHURCH => __("Églises concernées"),
			self::DEPARTMENT => __("Départements concernées"),
			self::IMPACT_FAMILIES => __("Familles d'impact concernées")
		};
	}
}
