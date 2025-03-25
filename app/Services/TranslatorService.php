<?php

namespace App\Services;

use Illuminate\Support\Facades\Http;

final class TranslatorService
{
	private const URL = 'https://clients5.google.com/translate_a/t';

	private const CLIENT = '?client=dict-chrome-ex';

	private const SOURCE_LANGUAGE = '&sl=fr';

	private const TARGET_LANGUAGE = '&tl=en&';

	/**
	 * @param string $text
	 * @return string
	 */
	public static function call(string $text): string
	{
		return TranslatorService::callApi($text)[0];
	}

	/**
	 * Translate text from one language to another.
	 *
	 * @param string $text
	 * @return array|mixed
	 */

	private static function callApi(string $text): mixed
	{
		$response = Http::get(TranslatorService::URL . self::CLIENT . self::SOURCE_LANGUAGE . self::TARGET_LANGUAGE . "q=" . $text);
		return $response->json();
	}
}
