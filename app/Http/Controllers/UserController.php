<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class UserController extends Controller
{
	public function unverified(): View
	{
		return view('users.unverified')->with('users', User::query()
			->whereNull('validated_at')
			->with('images')
			->get());
	}

	public function verified(): View
	{
		return view('users.verified')->with('users', User::query()
			->whereNotNull('validated_at')
			->with('images')
			->get());
	}

	public function rejected(): View
	{
		return view('users.rejected')
			->with('users', User::query()->where(''));
	}

	public function showValidation(User $user): View
	{
		return view('users.validate')->with('user', $user);
	}

	public function storeValidation(Request $request, User $user): RedirectResponse
	{
		$user->update([
			'validated_at' => now(),
			'admin_id' => $request->user()->id,
		]);

		return to_route('users.unverified')->with('success', __("L'identité de l'utilisateur a été validée."));
	}

	public function show(User $user): View
	{
		return view('users.show')->with('user', $user);
	}

	public function myValidations(): View
	{
		return view('users.verified')->with('users', request()->user()->validated()->with('image')->get());
	}
}
