<?php

namespace App\Models;

use App\Traits\CountsRelationships;
use Illuminate\Database\Eloquent\Relations\Pivot;

class AdminTitle extends Pivot
{
	use CountsRelationships;
	protected $guarded = false;
}
