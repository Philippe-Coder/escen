<?php

namespace App\Http\Controllers;

use App\Enums\LogActionTypeEnum;
use App\Http\Requests\LegalNoticeRequest;
use App\Models\Log;
use App\Models\Setting;
use Illuminate\Http\RedirectResponse;
use Illuminate\View\View;

class LegalNoticesController extends Controller
{
	public function show(): View
	{
		return view('others.legal_notices.show')->with("legalNotice", Setting::findByName(Setting::LEGAL_NOTICES)?->value);
	}

	public function edit(): View
	{
		return view('others.legal_notices.edit')->with('legalNotice', Setting::findByName(Setting::LEGAL_NOTICES)?->value);
	}

	public function update(LegalNoticeRequest $request): RedirectResponse
	{
		Setting::query()->updateOrCreate(["name" => Setting::LEGAL_NOTICES], ["value" => $request->input("legal_notices")]);
		Log::create(LogActionTypeEnum::UPDATE, "Mise à jour des mentions légales");
		return to_route("legal_notices.show")->with("success", __("Mentions légales mises à jour avec succès"));
	}
}
