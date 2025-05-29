<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Resources\SettingRessource;
use App\Models\Setting;
use Illuminate\Http\Resources\Json\AnonymousResourceCollection;

class SettingApiController extends Controller
{

	public function __invoke(): AnonymousResourceCollection
	{
		return SettingRessource::collection(Setting::all(['code', 'value', 'updated_at']));
	}
}
