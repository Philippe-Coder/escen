<?php

namespace App\Http\Controllers;

use App\Http\Requests\ProfileUpdateRequest;
use Illuminate\Http\RedirectResponse;
use Illuminate\View\View;

class ProfileController extends Controller
{

	public function show(): View
	{
		return view('stars.profile.index', [
			'user' => $user = request()->user(),
			'validated' => $user->validated()->with('images')->orderByDesc('validated_at')->paginate(20)
		]);
	}

	public function update(ProfileUpdateRequest $request): RedirectResponse
	{
		$request->user()->fill($request->validated());

		if ($request->user()->isDirty('email')) {
			$request->user()->email_verified_at = null;
		}

		$request->user()->save();

		return to_route('profile.edit')->with('status', 'profile-updated');
	}
}
