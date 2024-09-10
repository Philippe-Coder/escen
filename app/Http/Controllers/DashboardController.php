<?php

namespace App\Http\Controllers;

use App\Enums\TypeTrajetEnum;
use App\Enums\VehicleValidationStatutEnum;
use App\Models\Trajet;
use App\Models\Vehicle;
use Illuminate\Http\Response;
use Illuminate\Support\Facades\Storage;
use Illuminate\View\View;
use stdClass;
use Throwable;

class DashboardController extends Controller
{
	//
	public function index(): View
	{
		$vehicles = Vehicle::query()
			->with('image')
			->with('user')
			->where('status', VehicleValidationStatutEnum::PENDING)
			->orderByDesc('validated_at')
			->limit(5)
			->get(['brand', 'immatriculation', 'validated_at','user_id', 'created_at', 'slug', 'id']);


		return view('dashboard.dashboard')
			->with('vehicles', $vehicles);
	}

	public function trajets(TypeTrajetEnum $type = TypeTrajetEnum::ONEWAY): Response
	{
		try {
			$data = Trajet::query()
				->withCount('reservations')
				->with('initiator:id,lastname,firstname')
				->with('activity:id,name', 'activity.images:image_path')
				->orderByDesc('created_at')
				->where('type', $type)
//				->whereDate('created_at', today())
				->limit(5)->get()
				->map(function (Trajet $trajet) {
//					dd($trajet->activity->images);
					$data = new stdClass();
					$data->image = Storage::url($trajet->activity->getImage()?->getAttribute('image_path') ?? '');
					$data->initiator = $trajet->initiator->getFullName();
					$data->activityName = $trajet->activity->getAttribute('name');
					$data->date = formatDateBasedOnLocale($trajet->getAttribute('created_at'), 'dS M Y');
					$data->places = $trajet->getAttribute('places');
					$data->reservations = $trajet->reservations()->count();
					return $data;
				})
				->toArray();
		} catch (Throwable $e) {
			return __500($e->getMessage());
		}
		return __200(data: [$data]);
	}
}
