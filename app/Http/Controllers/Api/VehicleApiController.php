<?php

namespace App\Http\Controllers\Api;

use App\Enums\TypeImageEnum;
use App\Http\Controllers\Controller;
use App\Http\Requests\Api\VehicleApiRequest;
use App\Http\Resources\VehicleResource;
use App\Models\{Image, Vehicle};
use App\Traits\File\FileManagementTrait;
use Illuminate\Http\{Request, Response};
use Illuminate\Http\Resources\Json\AnonymousResourceCollection;
use Throwable;

class VehicleApiController extends Controller
{

	use FileManagementTrait;

	private const FOLDER = 'vehicle_papers';

	public function store(Request $request): Response|VehicleResource
	{
		setAppLocale();

		$validator = validator($request->all(), ...VehicleApiRequest::validationTools());

		if ($validator->fails()) {
			return __422($validator->errors()->first());
		}

		try {
			/**
			 * @var Vehicle $vehicle
			 */
			$vehicle = Vehicle::query()->create([
				'brand' => $request->input('brand'),
				'model' => $request->input('model'),
				'immatriculation' => $request->input('immatriculation'),
				'color' => $request->input('color'),
				'user_id' => auth()->id(),
			]);

			$images = TypeImageEnum::only([1, 2, 3, 4, 5])->map(function (TypeImageEnum $enum) use ($request) {
				$namePrefix = str($request->user()->getFullName() . '_' . $enum->camelLowerName())->slug('_');
				return new Image([
					'image_path' => $this->storeFile($request, $enum->camelLowerName(), self::FOLDER, $namePrefix),
					'type' => $enum
				]);
			});

			$vehicle->images()->createMany($images->toArray());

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
