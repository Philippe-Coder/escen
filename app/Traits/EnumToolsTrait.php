<?php

namespace App\Traits;

use App\Enums\LocaleEnum;
use Illuminate\Support\Collection;

trait EnumToolsTrait
{
	public static function values(): array
	{
		$values = [];
		foreach (self::cases() as $case) {
			$values[] = $case->value;
		}
		return $values;
	}

	public static function except(iterable|int $keys): Collection
	{
		return self::all()->except($keys);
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

	public function translated(?LocaleEnum $locale = null): string
	{
		return __($this->value, locale: ($locale ?? getUserLocale())->camelLowerName());
	}

	/**
	 * Retourne le name de l'instance actuelle en minuscule
	 * @return string
	 */
	public function camelLowerName(): string
	{
		return str($this->name)->lower()->camel()->toString();
	}

	public function slugged(string $separator = '_'): string
	{
		return str($this->name)->slug($separator)->toString();
	}
}
