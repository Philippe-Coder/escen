<?php

namespace App\Http\Controllers;

use App\Enums\TypeVehicleEnum;
use App\Enums\VehicleValidationStatutEnum;
use App\Models\Vehicle;
use App\Notifications\Validations\Vehicles\VehicleVerificationSuspendedNotification;
use App\Notifications\Validations\Vehicles\VehicleVerifiedNotification;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Http\{RedirectResponse, Request};
use Illuminate\Support\Str;
use Illuminate\Validation\Rule;
use Illuminate\View\View;

class VehicleController extends Controller
{
	public function unverified(): View
	{
		session()->put('ShowButton', true);
		return view('vehicles.unverified')
			->with(
				'vehicles',
				Vehicle::query()
					->with('image')
					->with('user')
					->whereNull('validated_at')
					->orderByDesc('created_at')
					->paginate(6)
			);
	}

	public function verified(): View
	{
		return view('vehicles.verified')
			->with(
				'vehicle',
				Vehicle::query()
					->whereNotNull('validated_at')
					->with('image', 'user')
					->get()
			);
	}


	public function temporallyRejected(): View
	{

		return view('vehicles.rejected')
			->with(
				'vehicles',
				Vehicle::query()
					->with('images')
					->where('status', VehicleValidationStatutEnum::TEMPORALLY_REFUSED)
					->orderBy('validated_at')
					->get()
			);
	}

	public function categoricallyRejected(): View
	{
		return view('vehicles.show')
			->with(
				'vehicles',
				Vehicle::query()
					->with('images')
					->where('status', VehicleValidationStatutEnum::REFUSED)
					->orderBy('validated_at')
					->get()
			);
	}


	public function showValidation(Vehicle $vehicle): View
	{
		return view('vehicles.validate')
			->with('vehicle', $vehicle->load('papers.images')->load('image'))
			->with('images:type,imageable_id,imageable_type,image_path', 'user')
			->with('types', VehicleValidationStatutEnum::only([2, 3]));
	}

	public function storeValidation(Request $request, Vehicle $vehicle): RedirectResponse
	{
		$request->validate([
			'decision' => ['required', 'in:1,0'],
			'type' => ['nullable', 'required_if:decision,0', Rule::enum(VehicleValidationStatutEnum::class)],
			'motif' => ['nullable', 'required_if:decision,0', 'string']
		], [
			'decision.in' => __("Une erreur s'est produite. Veuillez rafraîchir la page et réessayez"),
			'required_if' => __("Le motif et le type de décision sont obligatoires dans le cas d'une invalidation")
		]);

		$decision = $request->boolean('decision') === true ? VehicleValidationStatutEnum::ACCEPTED : $request->enum('type', VehicleValidationStatutEnum::class);

		$vehicle->update([
			'validated_at' => now(),
			'admin_id' => $request->user()->id,
			'status' => $decision,
			'motif' => $request->input('motif')
		]);

		if ($decision === VehicleValidationStatutEnum::ACCEPTED) {
			($user = $vehicle->user)->notify(new VehicleVerifiedNotification(Str::lower($user->locale->name)));
		} elseif ($decision === VehicleValidationStatutEnum::TEMPORALLY_REFUSED) {
			($user = $vehicle->user)->notify(new VehicleVerificationSuspendedNotification(Str::lower($user->locale->name)));
		}

		return to_route('vehicles.unverified')->with('success', __("Les informations du véhicules ont été " . $decision->value));
	}


	public function show(Vehicle $vehicle): View
	{
		return view('vehicles.validate')
			->with('types', VehicleValidationStatutEnum::only([2, 3]))
			->with('vehicle', $vehicle);
	}

	public function myValidations(): View
	{
		session()->put('ShowButton', false);
		return view('vehicles.verified')->with(
			'vehicles',
			Vehicle::query()->whereNotNull('validated_at')
				->where('admin_id', auth()->id())
				->paginate()
		);
	}

	public function search(Request $request): View
	{
		return view('vehicles.unverified')->with([
			'vehicles' => Vehicle::query()
				->when(
					$request->input('type') !== 'all',
					fn(Builder $builder) => $builder->where('type', $request->enum('type', TypeVehicleEnum::class)),
				)
				->paginate(),
		]);
	}


}
