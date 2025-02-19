<?php

namespace App\Http\Middleware;

use App\Enums\UserValidationStatutEnum;
use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class EnsureUserHasVerifiedAccount
{
	public function handle(Request $request, Closure $next): Response
	{
//		if ($request->user()->getAttribute('status') === UserValidationStatutEnum::PENDING)
//			abort(401, __("Vous ne pouvez accéder à l'application sans que votre compte ne soit validé"));

		return $next($request);
	}
}
