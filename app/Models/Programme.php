<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Programme extends Model
{
    public function typeProgramme(): BelongsTo
    {
			return $this->belongsTo(TypeProgramme::class);
    }

		public function activities(): HasMany
		{
			return $this->hasMany(Activity::class);
		}
}
