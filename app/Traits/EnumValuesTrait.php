<?php

namespace App\Traits;

use App\Enums\LocaleEnum;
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
		return self::all()->only($keys);
	}

	public static function all(): Collection
	{
		return collect(self::cases());
	}

	/**
	 * Retourne le name de l'instance actuelle en minuscule
	 * @return string
	 */
	public function camelLowerName(): string
	{
		return str($this->name)->lower()->camel()->toString();
	}

	public function translated(?LocaleEnum $locale = null): string
	{
		return __($this->value, locale: ($locale ?? getUserLocale())->camelLowerName());
	}
}
