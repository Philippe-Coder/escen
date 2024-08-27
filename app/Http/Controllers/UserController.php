<?php

namespace App\Http\Controllers;

use App\Enums\UserValidationStatutEnum;
use App\Models\User;
use App\Notifications\Validations\{Users\AccountVerifiedNotification};
use App\Notifications\Validations\Users\AccountVerificationSuspendedNotification;
use Illuminate\Http\{RedirectResponse, Request};
use Illuminate\Support\Str;
use Illuminate\Validation\Rule;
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
		return view('users.verified')
			->with('users', User::query()
				->whereNotNull('validated_at')
				->with('images')
				->get()
			);
	}

	public function temporallyRejected(): View
	{
		return view('users.rejected')
			->with('users', User::query()->with('validator:id,lastname,firstname')
				->with('images')
				->with('department:id,name')
				->where('status', UserValidationStatutEnum::TEMPORALLY_REFUSED)
				->orderBy('validated_at')
				->get()
			);
	}

	public function categoricallyRejected(): View
	{
		return view('users.rejected')
			->with('users', User::query()->with('validator:id,lastname,firstname')
				->with('images')
				->with('department:id,name')
				->where('status', UserValidationStatutEnum::REFUSED)
				->orderBy('validated_at')
				->get()
			);
	}

	public function showValidation(User $user): View
	{
		if ($user->getAttribute('church_id') !== auth()->user()->church_id)
			abort(403);

		return view('users.validate')
			->with('user', $user)
			->with('types', UserValidationStatutEnum::only([2, 3]));
	}

	public function storeValidation(Request $request, User $user): RedirectResponse
	{
		if ($user->getAttribute('church_id') !== $request->user()->church_id)
			abort(403);

		$request->validate([
			'decision' => ['required', 'in:1,0'],
			'type' => ['nullable', 'required_if:decision,0', Rule::enum(UserValidationStatutEnum::class)],
			'motif' => ['nullable', 'required_if:decision,0', 'string']
		], [
			'decision.in' => __("Une erreur s'est produite. Veuillez rafraîchir la page et réessayez"),
			'required_if' => __("Le motif et le type de décision sont obligatoires dans le cas d'une invalidation")
		]);

		$decision = $request->boolean('decision') === true ? UserValidationStatutEnum::ACCEPTED : $request->enum('type', UserValidationStatutEnum::class);

		$user->update([
			'validated_at' => now(),
			'admin_id' => $request->user()->id,
			'status' => $decision,
			'motif' => $request->input('motif'),
			'can_update_profile' => $request->enum('type', UserValidationStatutEnum::class) === UserValidationStatutEnum::TEMPORALLY_REFUSED
		]);

		if ($decision === UserValidationStatutEnum::ACCEPTED) {
			$user->notify(new AccountVerifiedNotification(Str::lower($user->locale->name)));
		} elseif ($decision === UserValidationStatutEnum::TEMPORALLY_REFUSED) {
			$user->notify(new AccountVerificationSuspendedNotification(Str::lower($user->locale->name)));
		}

		return to_route('users.unverified')->with('success', __("L'identité de l'utilisateur a été " . $decision->value));
	}

	public function show(User $user): View
	{
		return view('users.show')->with('user', $user);
	}

	public function myValidations(): View
	{
		return view('users.my-verifications')->with('users', request()->user()->validated()->with('images')->get());
	}
}
