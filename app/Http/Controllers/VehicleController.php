<?php

namespace App\Http\Controllers;

use App\Enums\VehicleValidationStatutEnum;
use App\Http\Controllers\Controller;
use App\Models\Vehicle;
use Illuminate\Http\Request;
use Illuminate\View\View;

class VehicleController extends Controller
{
    public function unverified(): View
    {
        return view('vehicules.unverified')->with('vehicle', Vehicle::query()
            ->whereNull('validated_at')
            ->with('images:type,imageable_id,imageable_type,image_path', 'user')
            ->get());
    }

    public function verified(): View
    {
        return view('vehicules.verified')
            ->with(
                'vehicle',
                Vehicle::query()
                    ->whereNotNull('validated_at')
                    ->with('images:type,imageable_id,imageable_type,image_path', 'user')
                    ->get()
            );
    }
    public function showValidation(Vehicle $vehicule): View
    {
        return view('vehicules.validate')
            ->with('vehicule', $vehicule)
            ->with('images:type,imageable_id,imageable_type,image_path', 'user')
            ->with(
                'types',
                VehicleValidationStatutEnum::only([2, 3])

            );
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
