<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Redirect;
use Illuminate\View\View;

class UserController extends Controller
{
	public function unverifiedUsers(): View
	{
			return view('users.unverified')->with('users', User::query()->whereNull('validated_at')->get());
	}

	public function verifiedUsers(): View
	{		
		return view('users.verified')
			->with('users', User::query()->whereNotNull('validated_at')->get());
	}

	public function ShowValidation(User $user): View
	{
		return view('user.validate')->with('user', $user);
	}

	public function storeValidation(Request $request, User $user): RedirectResponse
	{
		$user->update([
			'validated_at' => now(),
			'admin_id' => $request->user()->id,
		]);

		return to_route('users.unverified')->with('success', __("L'identité de l'utilisateur a été validée."));
	}
}
