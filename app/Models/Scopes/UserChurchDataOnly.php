<?php

namespace App\Models\Scopes;

use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Scope;
use Illuminate\Support\Facades\Auth;

class UserChurchDataOnly implements Scope
{

	public function apply(Builder $builder, Model $model): void
	{
		$builder->when(auth()->id() !== null, function () use ($builder, $model) {
			if (!request()->wantsJson())
				if (Auth::check()) $builder->where($model->getTable() . '.church_id', request()->user()->church_id);
		});
	}
}
