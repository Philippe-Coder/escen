<?php

namespace App\Http\Controllers;

use App\Enums\LocaleEnum;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;

class SetLocaleController extends Controller
{
	public function __invoke(Request $request): RedirectResponse
	{
		$request->validate([
			'locale' => ['required', 'in:fr,en']
		]);

		session()->put('locale', $request->input('locale', 'fr'));

		$request->user()?->update(['locale' => LocaleEnum::tryFromAppLocale(session('locale'))]);

		return back();
	}
}
