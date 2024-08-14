<?php

namespace App\Models;

use App\Models\Scopes\UserChurchDataOnly;
use Illuminate\Database\Eloquent\Attributes\ScopedBy;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;

#[ScopedBy(UserChurchDataOnly::class)]
class Trajet extends Model
{
	public function activity(): BelongsTo
	{
		return $this->belongsTo(Activity::class);
	}

	public function  users():BelongsToMany
	{
		return $this->belongsToMany(User::class);
	}
}
