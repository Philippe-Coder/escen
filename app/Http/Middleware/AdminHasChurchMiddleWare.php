<?php

namespace App\Http\Middleware;

use App\Models\Setting;
use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class AdminHasChurchMiddleWare
{

	public function handle(Request $request, Closure $next): Response
	{
		if (!$request->user()->church_id) {
			abort(403, transformStringBasedOnTokens(
				getSentence("admin-doesnt-have-church",  $request->user()->locale), [
					'support-mail' => Setting::findByName(Setting::SUPPORT_MAIL)->value,
					'support-phone' => Setting::findByName(Setting::CONTACT_PHONE)->value,
				]
			));
		}
		return $next($request);
	}
}
