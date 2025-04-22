<?php

namespace App\Http\Controllers\Auth;

use App\Enums\LogActionTypeEnum;
use App\Http\Controllers\Controller;
use App\Http\Requests\Auth\LoginRequest;
use App\Models\Admin;
use App\Models\Log;
use App\Models\Setting;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Validation\ValidationException;
use Illuminate\View\View;

class AuthenticatedSessionController extends Controller
{

	/**
	 * Handle an incoming authentication request.
	 * @throws ValidationException
	 */
	public function store(LoginRequest $request): RedirectResponse
	{
		$request->authenticate();

		$request->session()->regenerate();

		/**
		 * @var Admin $user
		 */
		$user = $request->user();

		if (!$user->church_id) {

			Auth::guard('web')->logout();

			abort(403, transformStringBasedOnTokens(
				getSentence('admin-doesnt-have-church', $user->locale), [
					'support-mail' => Setting::findByName(Setting::SUPPORT_MAIL)->value,
					'support-phone' => Setting::findByName(Setting::CONTACT_PHONE)->value,
				]
			));
		}

		Log::create(LogActionTypeEnum::OTHERS, "Connexion à l'application");

		return redirect()->intended(route('dashboard'))->with('success', __('Ravi de vous revoir') . ' ' . $user->getFullName());
	}

	public function create(): View
	{
		return view('auth.login');
	}

	public function destroy(Request $request): RedirectResponse
	{

		Log::create(LogActionTypeEnum::OTHERS, "Déconnexion de l'application");

		Auth::guard('web')->logout();

		$request->session()->invalidate();

		$request->session()->regenerateToken();

		return to_route('login');
	}
}
