<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Concerns\HasUuids;
use Illuminate\Database\Eloquent\Relations\MorphTo;
use MongoDB\Laravel\Eloquent\Model;

class FcmDeviceToken extends Model
{
	use HasUuids;

	public $timestamps = false;
	protected $guarded = ['uuid'];
	protected $keyType = 'string';
	protected $primaryKey = 'uuid';

	public function tokenable(): MorphTo
	{
		return $this->morphTo();
	}
}
