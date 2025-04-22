<?php

namespace App\Models\Scopes;

use App\Enums\TypeRoleEnum;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Scope;
use Illuminate\Support\Facades\Auth;

class UserChurchDataOnly implements Scope
{

	public function apply(Builder $builder, Model $model): void
	{
		$builder->when(auth()->id() !== null, function () use ($builder, $model) {
			// Si c'est une requête web
			if (!request()->wantsJson()) {
				if (Auth::check()) {
					$builder->when(
						request()->user()->role->isAbove(TypeRoleEnum::SUPER_ADMIN),
						function ($builder) {
							if (!request()->user()->current_church) {
								Model::withoutTimestamps(fn() => request()->user()->update(['current_church' => request()->user()->church_id]));
							}
							$builder->where('church_id', request()->user()->current_church ?? request()->user()->church_id);
						},
						fn($builder) => $builder->where('church_id', request()->user()->church_id),
					);
				}
			}
		});
	}
}
