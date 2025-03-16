<?php

namespace App\Http\Controllers;

use App\Http\Requests\SettingRequest;
use App\Models\Setting;
use Illuminate\Http\RedirectResponse;
use Illuminate\View\View;

class SettingController extends Controller
{
	public function index(): View
	{
		return view("others.settings.index")->with('settings', Setting::all());
	}

	public function update(SettingRequest $request, Setting $setting): RedirectResponse
	{
		$setting->update(['value' => $request->input("value")]);
		return to_route("settings.index")->with('success', __("Parametrè mis à jour avec succès"));
	}


//	public function destroy(Setting $setting): RedirectResponse
//	{
//		if(collect(Setting::NOT_DELETABLE_SETTINGS)->contains($setting->name)) {
//			return back()->with('error', __("Vous n'êtes pas autorisé à supprimer le paramètre", ['data' => $setting->name]));
//		}
//
//		return to_route("settings.index")->with('success', __("Parametrès supprimé avec succès"));
//	}
}
