<?php

namespace App\Http\Controllers;

use App\Enums\LogActionTypeEnum;
use App\Http\Requests\PSCRequest;
use App\Models\Log;
use App\Models\Setting;
use Illuminate\Http\RedirectResponse;
use Illuminate\View\View;

/**
 * PSC = Politique de Suppression de Compte
 */
class PSCController extends Controller
{
	public function show(): View
	{
		return view('others.psc.show')->with("psc", Setting::findByName(Setting::PSC)?->value);
	}

	public function edit(): View
	{
		return view('others.psc.edit')->with('psc', Setting::findByName(Setting::PSC)?->value);
	}

	public function update(PSCRequest $request): RedirectResponse
	{
		Setting::query()->updateOrCreate(["name" => Setting::PSC], ["value" => $request->input("psc")]);
		Log::create(LogActionTypeEnum::UPDATE, "Mise à jour de la politique de suppression de compte");
		return to_route("psc.show")->with("success", __("Politique de suppression de compte mise à jour avec succès"));
	}
}
