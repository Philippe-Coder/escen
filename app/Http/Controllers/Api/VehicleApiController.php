<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Resources\VehicleResource;
use App\Models\User;
use App\Models\Vehicle;
use GuzzleHttp\Promise\Create;
use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\AnonymousResourceCollection;
use Throwable;
use Illuminate\Support\Str;


class VehicleApiController extends Controller
{
	public function store(Request $request)
	{
		$validator = validator($request->all(), [
			'brand' => ['required'],
			'model' => ['required'],
			'immatriculation' => ['required'],
			'couleur' => ['required']
		]);

		if ($validator->fails()) {
			return __422($validator->errors()->first());
		}

		try {
			$user = $request->user();
			
			$slug = Str::slug($request->input('model') . '-' . $request->input('immatriculation'));
			/**
			 * @var Vehicle $vehicle
			 */

			$vehicle = Vehicle::query()->create([
				'brand' => $request->input('brand'),
				'model' => $request->input('model'),
				'immatriculation' => $request->input('immatriculation'),
				'couleur' => $request->input('couleur'),
				'user_id' => $user->id,
				'slug' => $slug,

			]);
			if ($request->hasFile('images')) {
				$vehicle->images()->create([]);
			}
		} catch (Throwable $exception) {
			return __500($exception->getMessage());
		}


		return new VehicleResource($vehicle->load('images'));
	}

	public function index(): AnonymousResourceCollection
	{
		return VehicleResource::collection(request()->user()->vehicles()->with('images')->get());
	}
}
