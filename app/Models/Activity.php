<?php

namespace App\Models;

use App\Models\Scopes\UserChurchDataOnly;
use App\Traits\Routing\GenerateUniqueSlugTrait;
use Illuminate\Database\Eloquent\{Attributes\ScopedBy, Collection, Model};
use Illuminate\Database\Eloquent\Relations\{BelongsTo, HasMany, HasManyThrough, MorphMany, MorphToMany};
use phpDocumentor\Reflection\Types\Boolean;

/**
 * @property Program $program
 * @property Location $location
 * @property Room $room
 * @property Collection<array-key, Trajet> $trajets
 * @property Collection<array-key, Image> $images
 * @property Collection<array-key, TrajetUser> $reservations
 * @property Collection<array-key, TrajetUser> $trajetUsers
 * @property Collection<array-key, Department|ImpactFamily> $activityables
 */
#[ScopedBy(UserChurchDataOnly::class)]
class Activity extends Model
{
	use GenerateUniqueSlugTrait;

	protected $guarded = ['slug', 'created_at', 'updated_at', 'id'];


	protected $casts = [
		'date' => 'datetime',
		'end_datetime' => 'datetime',
		'is_online'=> "boolean",
		'is_in_person'=> "boolean",
	];

	public function program(): BelongsTo
	{
		return $this->belongsTo(Program::class);
	}

	public function trajets(): HasMany
	{
		return $this->hasMany(Trajet::class);
	}

	public function location(): BelongsTo
	{
		return $this->belongsTo(Location::class);
	}

	public function church(): BelongsTo
	{
		return $this->belongsTo(Church::class);
	}

	public function reservations(): HasManyThrough
	{
		return $this->trajetUsers();
	}

	public function trajetUsers(): HasManyThrough
	{
		return $this->hasManyThrough(TrajetUser::class, Trajet::class);
	}

	public function getImage(): Model|MorphMany|null
	{
		return $this->images()->first();
	}

	public function images(): MorphMany
	{
		return $this->morphMany(Image::class, 'imageable');
	}

	public function getLongitude(): float
	{
		return str($this->getAttribute('maps_location'))->after(',')->toFloat();
	}

	public function getLatitude(): float
	{
		return str($this->getAttribute('maps_location'))->before(',')->toFloat();
	}

	public function activityables(): HasMany
	{
		return $this->hasMany(Activityable::class);
	}

	public function departments(): MorphToMany
	{
		return $this->morphedByMany(Department::class, 'activityable', 'activityable');
	}

	public function impactFamilies(): MorphToMany
	{
		return $this->morphedByMany(ImpactFamily::class, 'activityable', 'activityable');
	}

	public function churches(): MorphToMany
	{
		return $this->morphedByMany(Church::class, 'activityable', 'activityable');
	}

	public function room(): BelongsTo
	{
		return $this->belongsTo(Room::class);
	}
}
