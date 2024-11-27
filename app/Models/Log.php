<?php

namespace App\Models;

use App\Enums\LogActionTypeEnum;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Concerns\HasUuids;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;


class Log extends Model
{
	use HasUuids;

	protected $guarded = ['id'];

	public $timestamps = false;

	protected $casts = [
		'date' => 'datetime',
		'action' => LogActionTypeEnum::class,
	];

	public static function create(int|Admin $admin, LogActionTypeEnum $action, string $description): Model|Builder
	{
		return static::query()->create([
			'admin_id' => $admin instanceof Admin ? $admin->getAttribute('id') : $admin,
			'action' => $action,
			'description' => $description,
			'date' => now(),
		]);
	}

	public function admin(): BelongsTo
	{
		return $this->belongsTo(Admin::class);
	}
}
