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
 * @property Collection<array-key, Message> $messages
 * @property Collection<array-key, User> $participants
 */
#[ScopedBy(UserChurchDataOnly::class)]
class Trajet extends Model
{
	use GenerateUniqueSlugTrait;

	protected $guarded = [];

	protected $casts = [
		'places' => 'integer',
		'given_places' => 'integer',
		'departure_time' => 'datetime',
//		'departure_time' => ApiDateTimeCast::class,
		'type' => TypeTrajetEnum::class,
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

	public function reservations(): HasMany
	{
		return $this->trajetUsers();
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

	public function getParticipants(): Collection
	{
		return $this->reservations()
			->with('appliquant')
			->where('status', DemandeStatutEnum::ACCEPTED)
			->get();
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
