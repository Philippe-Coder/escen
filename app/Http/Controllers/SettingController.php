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
		return to_route("settings.index")->with('success', __("Paramètre mis à jour avec succès"));
	}
}
