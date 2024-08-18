<?php

namespace App\Http\Controllers\Api;

use App\Enums\TypeTrajetEnum;
use App\Http\Controllers\Controller;
use App\Http\Resources\TrajetResource;
use App\Models\Trajet;
use Illuminate\Http\Request;
use Illuminate\Http\Response;
use Illuminate\Validation\Rule;
use Throwable;
use Illuminate\Support\Str;

class TrajetApiController extends Controller
{
	public function store(Request $request)
	{
		$validator = validator($request->all(), [
			'departure' => ['required'],
			'departure_time' => ['required', 'date_format:Y-m-d H:i:s'],
			'places' => ['required', 'integer'],
			'type' => ['required', Rule::enum(TypeTrajetEnum::class)]
		]);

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
