<?php

namespace App\Http\Controllers\Api;

use App\Enums\TypeTrajetEnum;
use App\Http\Controllers\Controller;
use App\Http\Requests\Api\TrajetApiRequest;
use App\Http\Resources\TrajetResource;
use App\Models\Trajet;
use Illuminate\Http\Request;
use Illuminate\Http\Response;
use Illuminate\Support\Str;
use Throwable;

class TrajetApiController extends Controller
{
	public function store(Request $request): Response|TrajetResource
	{
		$validator = validator($request->all(), ...TrajetApiRequest::validationConfigs());

		if ($validator->fails()) {
			return __422($validator->errors()->first());
		}

		try {

			$slug = Str::slug($request->input('departure') . '-' . $request->input('departure_time'));

			$trajet = Trajet::query()->create([
				'departure' => $request->input('departure'),
				'departure_time' => $request->input('departure_time'),
				'places' => $request->input('places'),
				'type' => $request->enum('type', TypeTrajetEnum::class),
				'activity_id' => $request->input('activityId'),
				'user_id' => $request->user()->id,
				'slug' => $slug,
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
