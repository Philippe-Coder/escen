<?php

namespace App\Traits;

use Illuminate\Support\Collection;

trait EnumValuesTrait
{
	public static function values(): array
	{
		$values = [];
		foreach (self::cases() as $case) {
			$values[] = $case->value;
		}
		return $values;
	}

	/**
	 * @param iterable|int $keys
	 * @return Collection
	 */
	public static function only(iterable|int $keys): Collection
	{
		return collect(self::cases())->only($keys);
	}

	/**
	 * Retourne le name de l'instance actuelle en minuscule
	 * @return string
	 */
	public function camelLowerName(): string
	{
		return str($this->name)->lower()->camel()->toString();
	}
}
