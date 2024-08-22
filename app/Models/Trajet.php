<?php

namespace App\Models;

use App\Casts\ApiDateTimeCast;
use App\Enums\TypeTrajetEnum;
use App\Models\Scopes\UserChurchDataOnly;
use App\Traits\Routing\GenerateUniqueSlugTrait;
use Illuminate\Database\Eloquent\Attributes\ScopedBy;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\{BelongsTo, BelongsToMany, HasMany};

/**
 * @property User $initiator
 */
#[ScopedBy(UserChurchDataOnly::class)]
class Trajet extends Model
{
	use GenerateUniqueSlugTrait;

	protected $guarded = [];

	protected $casts = [
		'places' => 'integer',
		'departure_time' => 'datetime',
//		'departure_time' => ApiDateTimeCast::class,
		'trajet' => TypeTrajetEnum::class,
	];

	public function activity(): BelongsTo
	{
		return $this->belongsTo(Activity::class);
	}

	public function users(): BelongsToMany
	{
		return $this->belongsToMany(User::class)->using(TrajetUser::class);
	}

	public function trajetUsers(): HasMany
	{
		return $this->hasMany(TrajetUser::class);
	}

	public function vehicle(): BelongsTo
	{
		return $this->belongsTo(Vehicle::class);
	}

	public function initiator(): BelongsTo
	{
		return $this->belongsTo(User::class, 'user_id');
	}
}
