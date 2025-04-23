<?php

namespace App\Models;

use App\Enums\LogActionTypeEnum;
use App\Models\Scopes\UserChurchDataOnly;
use Illuminate\Database\Eloquent\{Attributes\ScopedBy, Builder};
use Illuminate\Database\Eloquent\Concerns\HasUuids;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use MongoDB\Laravel\Eloquent\Model;


#[ScopedBy(UserChurchDataOnly::class)]
class Log extends Model
{
	use HasUuids;

	public $timestamps = false;
	protected $guarded = false;
	protected $casts = [
		'date' => 'datetime',
		'action' => LogActionTypeEnum::class,
	];

	public static function create(LogActionTypeEnum $action, string $description, ?string $details = null, $user = null): Model|Builder
	{
		$user = $user ?? request()->user();
		return static::query()->create([
			'admin_id' => $user->id,
			'action' => $action,
			'description' => $description,
			'details' => $details,
			'date' => now(),
			'church_id' => $user->current_church ?? $user->church_id
		]);
	}

	protected static function booted(): void
	{
		static::addGlobalScope('order-by-name', fn(Builder $builder) => $builder->orderByDesc('date'));
	}

	public function admin(): BelongsTo
	{
		return $this->belongsTo(Admin::class);
	}

	public function church(): BelongsTo
	{
		return $this->belongsTo(Church::class);
	}
}
