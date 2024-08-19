<?php


use App\Enums\LocaleEnum;
use Carbon\Carbon;

if (!function_exists('getSentence')) {
	function getSentence(string $key, ?LocaleEnum $locale = null): null|string
	{
		if (!$locale) $locale = getLocale();
		return config('sentences.' . $locale->camelLowerName() . '-' . $key);
	}
}

if (!function_exists('getLocale')) {
	function getLocale(): LocaleEnum
	{
		return auth()->user()?->locale ?? LocaleEnum::FR;
	}
}

if (!function_exists('formatDateForApi')) {
	function formatDateForApi(Carbon $date): string
	{
		return str($date->toDateTimeString())->replaceFirst(' ', 'T') . 'Z';
	}
}
