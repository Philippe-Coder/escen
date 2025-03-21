<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Resources\SettingRessource;
use App\Models\Setting;
use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\AnonymousResourceCollection;

class SettingController extends Controller
{

    public function __invoke(Request $request): AnonymousResourceCollection
    {
        return SettingRessource::collection(Setting::all(['code', 'value']));
    }
}
