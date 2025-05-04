<?php


use App\Enums\LocaleEnum;
use Carbon\Carbon;
use Illuminate\Support\Stringable;

if (!function_exists('getSentence')) {
	function getSentence(string $key, ?LocaleEnum $locale = null): null|string|Stringable
	{
		if (!$locale) $locale = getApiUserLocale();
//		dd('sentences.' . $locale->camelLowerName() . '-' . $key);
		return str(config('sentences.' . $locale->camelLowerName() . '-' . $key));
	}
}

if (!function_exists('getApiSentence')) {
	function getApiSentence(string $key, ?LocaleEnum $locale = null): null|string|Stringable
	{
		$sentence = getSentence($key, $locale);

		if (is_null($sentence)) {
			return null;
		}

		if (!$sentence->startsWith('<p>')) {
			$sentence = str('<p>' . $sentence);
		}

		if (!$sentence->endsWith('</p>')) {
			str($sentence .= '</p>');
		}

		return str($sentence);
	}
}

if (!function_exists('getUserLocale')) {
	function getUserLocale(): LocaleEnum
	{
		return request()->wantsJson() ? LocaleEnum::tryFromAppLocale(request()->header('Locale', 'fr')) : request()->user()->locale;
	}
}

if (!function_exists('formatDateForApi')) {
	function formatDateForApi(Carbon $date = null): string
	{
		return $date ? str($date->toDateTimeString())->replaceFirst(' ', 'T') . 'Z' : "";
	}
}

if (!function_exists('formatDateBasedOnLocale')) {
	function formatDateBasedOnLocale(Carbon $date = null, string $format = 'dS M Y'): string
	{
		if (!$date) return "";

		return $date->translatedFormat($format);
	}
}

if (!function_exists('formatDatetimeBasedOnLocale')) {
	function formatDatetimeBasedOnLocale(Carbon $date = null, string $dateFormat = 'dS M Y', string $timeFormat = 'H:i', bool $join = false): string
	{
		if (!$date) return "";
		if (app()->getLocale() === 'en') {
			$format = str($timeFormat)->replace('H:i', 'h:i a');
		}

		$formattedDate = formatDateBasedOnLocale($date, $dateFormat);

		if ($join) {
			$formattedDate .= getJoin();
		} else {
			$formattedDate .= ', ';
		}

		$formattedDate .= formatTimeBasedOnLocale($date, $timeFormat);
		return $formattedDate;

	}
}

if (!function_exists('getJoin')) {
	function getJoin(): string
	{
		return app()->getLocale() === 'en' ? ' at ' : ' à ';
	}
}

if (!function_exists('formatTimeBasedOnLocale')) {
	function formatTimeBasedOnLocale(Carbon $date, string $format = 'H:i'): string
	{
		if (app()->getLocale() === 'en') {
			$format = str($format)->replace('H:i', 'h:i a');
		}
		return $date->translatedFormat($format);
//		return $date->translatedFormat($format);
	}
}

if (!function_exists('getFirstCharacters')) {
	function getFirstCharacters(string $string): string
	{
		$str = str($string)
			->replace('_', ' ')
			->replace('\'', ' ')
			->explode(' ')
			->take(2)
			->map(fn($string) => str($string)->upper()->take(1));

		$newString = '';
		foreach ($str as $item) {
			$newString .= $item;
		}
		return $newString;
	}
}

if (!function_exists("diffForHumans")) {
	function diffInDays(Carbon $endDate = null, Carbon $startDate = null, bool $asInt = true, bool $absolute = true): int
	{
		$endDate = $endDate ?? Carbon::now();

		$diff = ($startDate ?? now())->diffInDays($endDate);
		if ($absolute) $diff = abs($diff);
		return $asInt ? (int)$diff : $diff;
	}
}

if (!function_exists('transformStringBasedOnTokens')) {
	/**
	 * Transforme une phrase en remplaçant les balises de remplacement par leurs valeurs correspondantes.
	 *
	 * @param string $sentence La phrase contenant des balises de remplacement à remplacer.
	 * @param array<string, int|string> $tags Un tableau associatif où les clés sont les balises de remplacement
	 * (sans deux-points) et les valeurs sont les remplacements.
	 * @return string La phrase transformée avec toutes les balises de remplacement remplacées par leurs valeurs correspondantes.
	 */
	function transformStringBasedOnTokens(string $sentence, array $tags): string
	{
		$sentence = str($sentence);
		foreach ($tags as $tag => $value) {
			$sentence = $sentence->replace(":$tag", $value);
		}
		return $sentence->toString();
	}
}
