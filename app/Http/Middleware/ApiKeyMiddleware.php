<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Symfony\Component\HttpFoundation\Response;

class ApiKeyMiddleware
{
	/**
	 * Vérifie la présence et la validité de l'entête Api-Key
	 *
	 * @param Request $request
	 * @param Closure $next
	 * @return mixed
	 */
	public function handle(Request $request, Closure $next): mixed
	{
		$requestApiKey = $request->header(env("API_KEY_HEADER_NAME"));

		if (!$requestApiKey || Hash::check(env('WEB_APP_API_KEY'), $requestApiKey) || Hash::check(env('MOBILE_APP_API_KEY'), $requestApiKey)) {
			return response()->json([
				'success' => false,
				'message' => 'Accès refusé. Clé API invalide ou manquante.'
			], Response::HTTP_FORBIDDEN);
		}

		return $next($request);
	}
}
