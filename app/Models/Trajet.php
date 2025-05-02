<?php

namespace App\Models;

use App\Enums\DemandeStatutEnum;
use App\Enums\TripStatutEnum;
use App\Enums\TypeTrajetEnum;
use App\Models\Scopes\UserChurchDataOnly;
use App\Traits\CountsRelationships;
use App\Traits\Routing\GenerateUniqueSlugTrait;
use Illuminate\Database\Eloquent\Attributes\ScopedBy;
use Illuminate\Database\Eloquent\{Collection, SoftDeletes};
use Illuminate\Database\Eloquent\Relations\{BelongsTo, BelongsToMany, HasMany, HasManyThrough, HasOne};
use MongoDB\Laravel\Eloquent\Model;

/**
 * @property User $initiator
 * @property Activity $activity
 * @property TypeTrajetEnum $type
 * @property Location $location
 * @property Box $box
 * @property TripStatutEnum $status
 * @property Collection<array-key, Message> $messages
 * @property Collection<array-key, User> $participants
 * @property Collection<array-key, User> $users
 * @property Collection<array-key, TrajetUser> $reservations
 */
#[ScopedBy(UserChurchDataOnly::class)]
class Trajet extends Model
{
	use GenerateUniqueSlugTrait, SoftDeletes, CountsRelationships;

	public $timestamps = false;
	protected $guarded = ['id'];
	protected $casts = [
		'places' => 'integer',
		'given_places' => 'integer',
		'departure_time' => 'datetime',
//		'departure_time' => ApiDateTimeCast::class,
		'type' => TypeTrajetEnum::class,
		'created_at' => 'datetime',
		'updated_at' => 'datetime',
		'ended_at' => 'datetime',
		'status' => TripStatutEnum::class,
		'rated' => 'bool'
	];

	protected $with = [
		'location'
	];

	protected $attributes = [
		'status' => TripStatutEnum::PENDING,
		'rated' => false
	];

	public function activity(): BelongsTo
	{
		return $this->belongsTo(Activity::class);
	}

	public function users(): BelongsToMany
	{
		return $this->belongsToMany(User::class)->using(TrajetUser::class);
	}

	public function vehicle(): BelongsTo
	{
		return $this->belongsTo(Vehicle::class);
	}

	public function initiator(): BelongsTo
	{
		return $this->belongsTo(User::class, 'user_id');
	}

	public function messages(): HasManyThrough
	{
		return $this->hasManyThrough(Message::class, Box::class);
	}

	public function participants(): HasMany
	{
		return $this->reservations()->where('status', DemandeStatutEnum::ACCEPTED);
	}

	public function reservations(): HasMany
	{
		return $this->trajetUsers();
	}

	public function trajetUsers(): HasMany
	{
		return $this->hasMany(TrajetUser::class);
	}

	public function location(): BelongsTo
	{
		return $this->belongsTo(Location::class);
	}

	public function box(): HasOne
	{
		return $this->hasOne(Box::class);
	}
}
