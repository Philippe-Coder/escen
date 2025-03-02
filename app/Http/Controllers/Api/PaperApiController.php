<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Resources\PaperResource;
use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\AnonymousResourceCollection;

class PaperApiController extends Controller
{

	public function __invoke(Request $request): AnonymousResourceCollection
	{
		return PaperResource::collection($request->user()->papers()->with('images')->get());
	}
}
