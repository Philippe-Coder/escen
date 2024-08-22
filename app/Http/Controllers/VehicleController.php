<?php

namespace App\Http\Controllers;

use App\Enums\VehicleValidationStatutEnum;
use App\Http\Controllers\Controller;
use App\Models\Vehicle;
use App\Notifications\Validations\Vehicles\VehicleVerificationSuspendedNotification;
use App\Notifications\Validations\Vehicles\VehicleVerifiedNotification;
use Illuminate\Http\{RedirectResponse, Request};
use Illuminate\View\View;
use Illuminate\Validation\Rule;
use Illuminate\Support\Str;

class VehicleController extends Controller
{
    public function unverified(): View
    {
        return view('vehicles.unverified')->with('vehicle', Vehicle::query()
            ->whereNull('validated_at')
            ->with('images:type,imageable_id,imageable_type,image_path', 'user')
            ->get());
    }

    public function verified(): View
    {
        return view('vehicles.verified')
            ->with(
                'vehicle',
                Vehicle::query()
                    ->whereNotNull('validated_at')
                    ->with('images:type,imageable_id,imageable_type,image_path', 'user')
                    ->get()
            );
    }
     
    public function temporallyRejected(): View
	{
		return view('vehicles.rejected')
			->with('vehicles', Vehicle::query()
				->with('images')
				->where('status', VehicleValidationStatutEnum::TEMPORALLY_REFUSED)
				->orderBy('validated_at')
				->get()
			);
	}

	public function categoricallyRejected(): View
	{
		return view('vehicles.rejected')
			    ->with('vehicules', Vehicle::query()
				->with('images')
				->where('status', VehicleValidationStatutEnum::REFUSED)
				->orderBy('validated_at')
				->get()
			);
	}



    public function showValidation(Vehicle $vehicule): View
    {
        return view('vehicles.validate')
            ->with('vehicule', $vehicule)
            ->with('images:type,imageable_id,imageable_type,image_path', 'user')
            ->with(
                'types',
                VehicleValidationStatutEnum::only([2, 3])

            );
    }

    public function storeValidation(Request $request, Vehicle $vehicule): RedirectResponse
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

        $vehicule->update([
            'validated_at' => now(),
            'admin_id' => $request->user()->id,
            'status' => $decision,
            'motif' => $request->input('motif'),
            'can_update_profile' => $request->enum('type', VehicleValidationStatutEnum::class) === VehicleValidationStatutEnum::TEMPORALLY_REFUSED
        ]);

        if ($decision === VehicleValidationStatutEnum::ACCEPTED) {
            ($user = $vehicule->user)->notify(new VehicleVerifiedNotification(Str::lower($user->locale->name)));
        } elseif ($decision === VehicleValidationStatutEnum::TEMPORALLY_REFUSED) {
            ($user = $vehicule->user)->notify(new VehicleVerificationSuspendedNotification(Str::lower($user->locale->name)));
        }

        return to_route('vehicles.unverified')->with('success', __("Les informations du véhicules ont été " . $decision->value));
    }


    public function show(Vehicle $vehicule): View
    {
        return view('users.show')->with('user', $vehicule);
    }

    public function myValidations(): View
    {
        return view('users.verified')->with('users', request()->user()->validated()->with('images')->get());
    }
}
