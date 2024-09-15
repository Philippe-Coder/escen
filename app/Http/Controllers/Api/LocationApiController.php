<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Resources\LocationResource;
use App\Models\Location;
use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\AnonymousResourceCollection;

class LocationApiController extends Controller
{
	public function __invoke(Request $request): AnonymousResourceCollection
	{
		return LocationResource::collection(Location::all());
	}
}
