<?php

namespace App\Http\Controllers;

use App\Enums\TypeImageEnum;
use App\Models\Scopes\UserChurchDataOnly;
use App\Models\User;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\View\View;

class MobileAppUserController extends Controller
{
	public function index(): View
	{
		return view('app-users.index')->with('users', User::query()
			->with('images', fn($builder) => $builder->where('type', TypeImageEnum::IMAGE))
			->with('church:id,name')
			->when(request()->user()->role === "Super-admin", fn(Builder $builder) => $builder->withoutGlobalScope(UserChurchDataOnly::class))
			->paginate()
		);
	}

	public function show(User $user): View
	{
		$user->load('images', 'trajets.activity.images');
		return view('app-users.show', compact('user'));
	}
}
