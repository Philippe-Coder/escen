<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Relations\MorphTo;
use MongoDB\Laravel\Eloquent\Model;

class Activityable extends Model
{
	public $timestamps = false;

	protected $guarded = ['id'];

	public function activityable(): MorphTo
	{
		return $this->morphTo();
	}
}
