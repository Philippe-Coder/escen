<?php

namespace App\Http\Controllers;

use App\Http\Requests\PrivacyPolicyRequest;
use App\Models\Setting;
use Illuminate\Http\RedirectResponse;
use Illuminate\View\View;

class PrivacyPolicyController extends Controller
{
	public function show(): View
	{
		return view("others.privacy_policy.show")->with("privacy_policy", Setting::findByName(Setting::PRIVACY_POLICY)?->value);
	}

	public function edit(): View
	{
		return view('others.privacy_policy.edit')->with('privacy_policy', Setting::findByName(Setting::PRIVACY_POLICY)?->value);
	}

	public function update(PrivacyPolicyRequest $request): RedirectResponse
	{
		Setting::query()->updateOrCreate(['name' => Setting::PRIVACY_POLICY], ['value' => $request->input('privacy_policy')]);
		return to_route('privacy_policy.show')->with('success', __("Politique de confidentialité mise à jour avec succès"));
	}
}
