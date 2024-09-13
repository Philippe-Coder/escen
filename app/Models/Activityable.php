<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Relations\MorphTo;
use Illuminate\Database\Eloquent\Relations\MorphToMany;
use Illuminate\Database\Eloquent\Relations\Pivot;

class Activityable extends Pivot
{
	public $timestamps = false;

//	protected $table = 'activityables';

	protected $guarded = ['id'];

	/*	public function departments(): MorphToMany
		{
			return $this->morphedByMany(Department::class, 'activityable');
		}

		public function impactFamilies(): MorphToMany
		{
			return $this->morphedByMany(ImpactFamily::class, 'activityable');
		}

		public function churches(): MorphToMany
		{
			return $this->morphedByMany(Church::class, 'activityable');
		}

		public function activityable(): MorphTo
		{
			return $this->morphTo();
		}*/
}
