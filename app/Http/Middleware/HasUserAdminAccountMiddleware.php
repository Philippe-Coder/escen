<?php

namespace App\Http\Middleware;

use App\Enums\TypeRoleEnum;
use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class HasUserAdminAccountMiddleware
{

	public function handle(Request $request, Closure $next): Response
	{
		if ($request->user()->linkedAdminAccount?->role->isAbove(TypeRoleEnum::ADMIN))
			return $next($request);

		return response()->json([
			'success' => false,
			'message' => __("Vous ne disposez pas des accréditations pour cette fonctionnalité")
		], Response::HTTP_FORBIDDEN);
	}
}
