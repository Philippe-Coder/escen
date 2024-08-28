<?php

namespace App\Http\Controllers;

use App\Enums\TypeImageEnum;
use App\Models\Scopes\UserChurchDataOnly;
use App\Models\User;
use Illuminate\View\View;

class MobileAppUserController extends Controller
{
	public function index(): View
	{
		return view('app-users.index')->with('users', User::query()
//			->withoutGlobalScope(UserChurchDataOnly::class)
			->with('images', fn($builder) => $builder->where('type', TypeImageEnum::IMAGE))
			->with('church:id,name')
			->paginate());
	}

	public function show(User $user): View
	{
		$user->load('images', 'trajets.activity.images');
		return view('app-users.show', compact('user'));
	}
}
