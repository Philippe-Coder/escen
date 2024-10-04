<?php

namespace App\Http\Controllers;

use App\Enums\{TypeImageEnum, UserValidationStatutEnum};
use App\Models\{Department, ImpactFamily, User};
use App\Models\Scopes\UserChurchDataOnly;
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
			->with('church', fn(BelongsTo $builder) => $builder->with('responsable')->select('id', 'name', 'admin_id'))
			->when(request()->user()->role === "Super-admin", fn(Builder $builder) => $builder->withoutGlobalScope(UserChurchDataOnly::class))
			->paginate()
		)->with('departments', Department::query()->orderBy('name')->get())
			->with('impactFamilies', ImpactFamily::query()->orderBy('name')->get())
			->with('status', UserValidationStatutEnum::cases())
			->with('oldValues', [
				'department' => '*',
				'status' => '*',
				'impact_family' => '*',
			]);
	}

	public function show(User $user): View
	{
		$scopeCallback = fn(BelongsTo $builder) => $builder->withoutGlobalScope(UserChurchDataOnly::class);
		$user->load('images')
			->load('trajets.activity.images')
			->load(['reservations.trajet' => fn(BelongsTo $builder) => $builder->withoutGlobalScope(UserChurchDataOnly::class)
				->with(['activity' => $scopeCallback])
			]);

//		dd($user);
		return view('app-users.show', compact('user'));
	}

	public function search(Request $request): View
	{
		$query = User::query()
			->with('images', fn($builder) => $builder->where('type', TypeImageEnum::IMAGE))
			->with('church', fn(BelongsTo $builder) => $builder->with('responsable')->select('id', 'name', 'admin_id'))
			->when(
				request()->user()->role === "Super-admin",
				fn(Builder $builder) => $builder->withoutGlobalScope(UserChurchDataOnly::class)
			)->whereNotNull('validated_at');

		return view('app-users.index')
			->with(
				'users', $query
				->when(
					$request->input('department') !== '*',
					fn($builder) => $builder->where('department_id', $request->input('department'))
				)->when(
					$request->input('impact_family') !== '*',
					fn($builder) => $builder->where('impact_family_id', $request->input('impact_family'))
				)->when(
					$request->input('status') !== '*',
					fn($builder) => $builder->where('status', $request->enum('status', UserValidationStatutEnum::class))
				)
				->paginate()
			)->with('departments', Department::query()->orderBy('name')->get())
			->with('impactFamilies', ImpactFamily::query()->orderBy('name')->get())
			->with('status', UserValidationStatutEnum::cases())
			->with('oldValues', [
				'department' => $request->input('department'),
				'status' => $request->input('status'),
				'impact_family' => $request->input('impact_family'),
			]);
	}
}
