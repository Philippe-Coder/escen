<?php


use App\Enums\LocaleEnum;
use Carbon\Carbon;

if (!function_exists('getSentence')) {
	function getSentence(string $key, ?LocaleEnum $locale = null): null|string
	{
		if (!$locale) $locale = getUserLocale();
		return config('sentences.' . $locale->camelLowerName() . '-' . $key);
	}
}

if (!function_exists('getUserLocale')) {
	function getUserLocale(): LocaleEnum
	{
		return LocaleEnum::tryFrom(request()->header('Locale', LocaleEnum::FR->value)) ?? LocaleEnum::FR;
	}
}

if (!function_exists('formatDateForApi')) {
	function formatDateForApi(Carbon $date): string
	{
		return str($date->toDateTimeString())->replaceFirst(' ', 'T') . 'Z';
	}
}

if (!function_exists('formatDateBasedOnLocale')) {
	function formatDateBasedOnLocale(Carbon $date, string $format = 'dS/m/Y', string $locale = 'fr'): string
	{
		setAppLocaleForUser($locale);
		return $date->translatedFormat($format);
	}
}
