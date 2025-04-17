<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Resources\SettingRessource;
use App\Models\Setting;
use Illuminate\Http\Resources\Json\AnonymousResourceCollection;

class GoogleApiKeysApiController extends Controller
{
	public function __invoke(): AnonymousResourceCollection
	{
		return SettingRessource::collection(
			Setting::query()->whereIn("name", [
				Setting::PLACE_API_KEY,
				Setting::POLYLINE_API_KEY,
				Setting::GOOGLE_MAPS_API_KEY,
				Setting::DISTANCE_AND_TIME_KEY,
			])->get()
		);
	}
}
