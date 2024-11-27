<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Concerns\HasUuids;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;


class Log extends Model
{
	use HasUuids;

	protected $guarded = ['id'];

	protected $casts = [
		'created_at' => 'datetime',
	];

	public function admin(): BelongsTo
	{
		return $this->belongsTo(Admin::class);
	}
}
