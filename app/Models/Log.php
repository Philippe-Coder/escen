<?php

namespace App\Models;

use App\Enums\LogActionTypeEnum;
use Illuminate\Database\Eloquent\{Builder};
use Illuminate\Database\Eloquent\Concerns\HasUuids;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use MongoDB\Laravel\Eloquent\Model;


class Log extends Model
{
	use HasUuids;

	protected $guarded = false;

	public $timestamps = false;

	protected $casts = [
		'date' => 'datetime',
		'action' => LogActionTypeEnum::class,
	];

	protected static function booted(): void
	{
		static::addGlobalScope('order-by-name', fn(Builder $builder) => $builder->orderByDesc('date'));
	}

	public static function create(LogActionTypeEnum $action, string $description, ?string $details = null, $user = null): Model|Builder
	{
		return static::query()->create([
			'admin_id' => $user->id ??  request()->user()->id,
			'action' => $action,
			'description' => $description,
			'details' => $details,
			'date' => now(),
		]);
	}

	public function admin(): BelongsTo
	{
		return $this->belongsTo(Admin::class);
	}
}
