<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Activity extends Model
{
	public function programme(): BelongsTo
	{
		return $this->belongsTo(Programme::class);
	}

	public function trajets(): HasMany
	{
		return $this->hasMany(Trajet::class);
	}

}

