<?php

namespace App\Models;

use App\Enums\DemandeStatutEnum;
use App\Enums\TypeTrajetEnum;
use App\Models\Scopes\UserChurchDataOnly;
use App\Traits\Routing\GenerateUniqueSlugTrait;
use Illuminate\Database\Eloquent\Attributes\ScopedBy;
use Illuminate\Database\Eloquent\Collection;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\{BelongsTo, BelongsToMany, HasMany};

/**
 * @property User $initiator
 * @property Activity $activity
 * @property TypeTrajetEnum $type
 * @property Location $location
 * @property Collection<array-key, Message> $messages
 * @property Collection<array-key, User> $participants
 */
#[ScopedBy(UserChurchDataOnly::class)]
class Trajet extends Model
{
	use GenerateUniqueSlugTrait;

	protected $guarded = ['id', 'created_at', 'updated_at'];

	protected $casts = [
		'places' => 'integer',
		'given_places' => 'integer',
		'departure_time' => 'datetime',
//		'departure_time' => ApiDateTimeCast::class,
		'type' => TypeTrajetEnum::class,
	];

	protected $with = [
		'location'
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

	public function messages(): HasMany
	{
		return $this->hasMany(Message::class);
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

	public function getLatitude(): float
	{
		return str($this->getAttribute('departure'))->before(',')->toFloat();
	}

	public function getLongitude(): float
	{
		return str($this->getAttribute('departure'))->after(',')->toFloat();
	}
}
