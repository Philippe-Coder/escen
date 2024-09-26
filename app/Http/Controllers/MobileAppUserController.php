<?php

namespace App\Http\Controllers;

use App\Enums\{TypeImageEnum, UserValidationStatutEnum};
use App\Models\Scopes\UserChurchDataOnly;
use App\Models\User;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Http\Request;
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

	public function search(Request $request): View
	{
		$query = User::query()
			->with('images', fn($builder) => $builder->where('type', TypeImageEnum::IMAGE))
			->with('church:id,name')
			->when(
				request()->user()->role === "Super-admin",
				fn(Builder $builder) => $builder->withoutGlobalScope(UserChurchDataOnly::class)
			)->whereNotNull('validated_at');

		return view('app-users.index')
			->with(
				'users', $query
				->when(
					$request->input('department') !== '*',
					fn(BelongsTo $builder) => $builder->where('department_id', $request->input('department'))
				)->when(
					$request->input('impactFamily') !== '*',
					fn(BelongsTo $builder) => $builder->where('impact_family_id', $request->input('impactFamily'))
				)->when(
					$request->input('status') !== '*',
					fn(BelongsTo $builder) => $builder->where('status', $request->enum('status', UserValidationStatutEnum::class))
				)
				->paginate()
			);
	}
}
