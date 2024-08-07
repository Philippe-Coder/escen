<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;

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
