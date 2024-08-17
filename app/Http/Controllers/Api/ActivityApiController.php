<?php

namespace App\Http\Controllers\Api;

use App\Models\Activity;
use Illuminate\Http\Request;
use App\Http\Controllers\Controller;
use App\Http\Resources\ActivityResource;
use Illuminate\Http\Resources\Json\AnonymousResourceCollection;

class ActivityApiController extends Controller
{
    public function index(): AnonymousResourceCollection
	{
		return ActivityResource::collection(request()->user()->church->activities()->get());
	}
}
