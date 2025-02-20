<?php

namespace App\Models;

use App\Traits\CountsRelationships;
use Illuminate\Database\Eloquent\Relations\MorphTo;
use MongoDB\Laravel\Eloquent\Model;

class Activityable extends Model
{
	use CountsRelationships;
	public $timestamps = false;

	protected $guarded = ['id'];

	public function activityable(): MorphTo
	{
		return $this->morphTo();
	}
}
