<?php

namespace App\Http\Controllers\Api;

use App\Enums\TypeTrajetEnum;
use App\Http\Controllers\Controller;
use App\Http\Requests\Api\TrajetApiRequest;
use App\Http\Resources\TrajetResource;
use App\Models\Trajet;
use Illuminate\Http\{Request, Response};
use Illuminate\Http\Resources\Json\AnonymousResourceCollection;
use LDAP\Result;
use Throwable;

class TrajetApiController extends Controller
{
	public function store(Request $request): Response|TrajetResource
	{
		setAppLocale();

		if (($validator = TrajetApiRequest::validate())->fails()) {
			return __422($validator->errors()->first());
		}

		try {
			$trajet = Trajet::query()->create([
				'departure' => $request->input('departure'),
				'departure_time' => $request->input('departureTime'),
				'places' => $request->input('places'),
				'type' => $request->enum('type', TypeTrajetEnum::class),
				'activity_id' => $request->input('activityId'),
				'user_id' => auth()->id()
			]);
		} catch (Throwable $exception) {
			return __500($exception->getMessage());
		}

		return new TrajetResource($trajet->load('activity'));
	}

	public function get(string $slug): Response|TrajetResource
	{
		if (!$trajet = Trajet::query()->firstWhere('slug', $slug)) {
			return __404();
		}

		return new TrajetResource($trajet->load('activity'));
	}

	
   } 
