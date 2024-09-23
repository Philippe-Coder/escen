<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Concerns\HasUuids;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\MorphTo;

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
