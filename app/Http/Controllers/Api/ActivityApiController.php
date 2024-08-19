<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Resources\ActivityResource;
use App\Http\Resources\TrajetResource;
use App\Models\Activity;
use App\Models\Trajet;
use App\Models\TrajetUser;
use Illuminate\Http\Resources\Json\AnonymousResourceCollection;
use PhpParser\Node\Expr\New_;
use Illuminate\Http\{Request, Response};

class ActivityApiController extends Controller
{
	public function index(): AnonymousResourceCollection
	{
		return ActivityResource::collection(request()->user()->church->activities()->get());
	}

	public function get(string $slug): Response|ActivityResource
	{
       if(!$trajet = Trajet::query()->firstWhere('slug', $slug)){
		return __404();
	   }

	   return new ActivityResource($trajet->load('trajets'));
	}
}
