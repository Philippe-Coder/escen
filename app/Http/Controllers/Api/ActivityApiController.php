<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Resources\ActivityResource;
use App\Models\Trajet;
use Illuminate\Http\{Response};
use Illuminate\Http\Resources\Json\AnonymousResourceCollection;

class ActivityApiController extends Controller
{
	public function index(): AnonymousResourceCollection
	{
		return ActivityResource::collection(request()->user()->church->activities()->get());
	}

	public function get(string $slug): Response|ActivityResource
	{
		if (!$trajet = Trajet::query()->firstWhere('slug', $slug)) {
			return __404();
		}

		return new ActivityResource($trajet->load('trajets'));
	}
}
