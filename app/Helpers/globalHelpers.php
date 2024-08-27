<?php


use App\Enums\LocaleEnum;
use Carbon\Carbon;

if (!function_exists('getSentence')) {
	function getSentence(string $key, ?LocaleEnum $locale = null): null|string|\Illuminate\Support\Stringable
	{
		if (!$locale) $locale = getApiUserLocale();
		return str(config('sentences.' . $locale->camelLowerName() . '-' . $key));
	}
}

if (!function_exists('getUserLocale')) {
	function getUserLocale(): LocaleEnum
	{
		return request()->wantsJson() ? LocaleEnum::tryFromAppLocale(request()->header('Locale')) : request()->user()->locale;
	}
}

if (!function_exists('formatDateForApi')) {
	function formatDateForApi(Carbon $date): string
	{
		return str($date->toDateTimeString())->replaceFirst(' ', 'T') . 'Z';
	}
}

if (!function_exists('formatDateBasedOnLocale')) {
	function formatDateBasedOnLocale(Carbon $date, string $format = 'dS M Y'): string
	{
		return $date->translatedFormat($format);
	}
}

if (!function_exists('formatDatetimeBasedOnLocale')) {
	function formatDatetimeBasedOnLocale(Carbon $date, string $format = 'dS M Y H:i'): string
	{
		if (app()->getLocale() === 'en') {
			$format = str($format)->replace('H:i', 'ha:i');
		}
		return formatDateBasedOnLocale($date, str($format)->before(' ')) . ' ' . formatTimeBasedOnLocale($date, str($format)->after(' '));
//		return $date->translatedFormat($format);
	}
}

if (!function_exists('formatTimeBasedOnLocale')) {
	function formatTimeBasedOnLocale(Carbon $date, string $format = 'H:i'): string
	{
		if (app()->getLocale() === 'en') {
			$format = str($format)->replace('H:i', 'ha:i');
		}
		return formatDateBasedOnLocale($date, str($format)->before(' ')) . ' ' . $date->translatedFormat(str($format)->after(' '));
//		return $date->translatedFormat($format);
	}
}
