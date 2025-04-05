<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Resources\StatisticResource;
use App\Models\Statistic;
use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\AnonymousResourceCollection;

class StatisticApiController extends Controller
{
	public function __invoke(Request $request): AnonymousResourceCollection
	{
		return StatisticResource::collection(Statistic::all());
	}
}
