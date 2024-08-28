<?php

namespace App\Http\Middleware;

use App\Models\User;
use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\{App, Auth, Session};
use Illuminate\Support\Str;
use Symfony\Component\HttpFoundation\Response;

class SetLocaleMiddleware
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

		$locale = Session::get('locale', 'fr');

		if (Auth::check()) {
			/**
			 * @var User $user
			 */
			$user = Auth::user();

			$locale = $user->locale->camelLowerName();
		}

		App::setLocale($locale);

		return $next($request);
	}
}
