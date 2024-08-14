<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Redirect;

class UserController extends Controller
{
	public function unverifiedUsers()
	{
			return view('users.unverified')
			->with('users', User::query()->whereNull('validated_at')->get());
	}

	public function verifiedUsers()
	{		
		return view('users.verified')
			->with('users', User::query()->whereNotNull('validated_at')->get());
	}

	// 3 - Interface de validation de l'identité
	public function ShowValidation(User $user)
	{
		return view('user.validate')->with('user', $user);
	}

	// 4 - Logique de validation d'identité
	public function storeValidation(Request $request, User $user): RedirectResponse
	{
		$user->update([
			'validated_at' => now(),
			'admin_id' => $request->user()->id,
		]);

		return to_route('users.unverified')->with('success', __("L'identité de l'utilisateur a été validée."));
	}
}
