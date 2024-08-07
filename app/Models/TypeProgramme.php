<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class TypeProgramme extends Model
{
	public function programmes(): HasMany
	{
		return $this->hasMany(Programme::class);
	}
}
