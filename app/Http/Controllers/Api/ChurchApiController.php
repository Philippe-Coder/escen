<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Resources\ChurchResource;
use App\Models\Church;
use Illuminate\Http\Resources\Json\AnonymousResourceCollection;

class ChurchApiController extends Controller
{
	public function __invoke(): AnonymousResourceCollection
	{
		return ChurchResource::collection(Church::query()
			->with('departments')
			->whereHas('departments')
			->get());
	}
}
