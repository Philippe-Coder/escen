<?php

namespace App\Http\Controllers;

use App\Http\Requests\CGURequest;
use App\Models\Setting;
use Illuminate\Http\RedirectResponse;
use Illuminate\View\View;

class CGUController extends Controller
{
	public function show(): View
	{
		return view('others.cgu.show')->with("cgu", Setting::findByName(Setting::CGU)?->value);
	}

	public function edit(): View
	{
		return view('others.cgu.edit')->with('cgu', Setting::findByName(Setting::CGU)?->value);
	}

	public function update(CGURequest $request): RedirectResponse
	{
		$setting = Setting::query()->updateOrCreate(["name" => Setting::CGU], ["value" => $request->input("cgu")]);
		return to_route("cgu.show")->with("success", __("Conditions générales d'utilisation mises à jour avec succès"));
	}
}
