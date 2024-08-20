<?php

namespace App\Http\Middleware;

use App\Enums\LocaleEnum;
use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class SetApiLocaleMiddleware
{
	/**
	 * Handle an incoming request.
	 *
	 * @param Request $request
	 * @param Closure $next
	 * @return Response
	 */
	public function handle(Request $request, Closure $next): Response
	{

		$locale = LocaleEnum::tryFrom($request->header('Locale', LocaleEnum::FR->value))?->camelLowerName() ?? env('APP_FALLBACK_LOCALE');
		app()->setLocale($locale);
		request()->setLocale($locale);
		$request?->setLocale($locale);

		return $next($request);
	}
}
