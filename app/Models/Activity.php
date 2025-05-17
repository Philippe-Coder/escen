<?php

namespace App\Models;

use App\Enums\ActivityStatusEnum;
use App\Models\Scopes\UserChurchDataOnly;
use App\Traits\CountsRelationships;
use App\Traits\Routing\GenerateUniqueSlugTrait;
use Illuminate\Database\Eloquent\{Attributes\ScopedBy, Builder, Collection};
use Illuminate\Database\Eloquent\Relations\{BelongsTo, HasMany, MorphOne, MorphToMany};
use MongoDB\Laravel\Eloquent\Model;


/**
 * @property Program $program
 * @property Location $location
 * @property Room $room
 * @property Collection<array-key, Trajet> $trajets
 * @property Image $image
 * @property Collection<array-key, TrajetUser> $reservations
 * @property Collection<array-key, TrajetUser> $trajetUsers
 * @property Collection<array-key, Department|ImpactFamily> $activityables
 * @property Collection<array-key, Department> $departments
 * @property Collection<array-key, ImpactFamily> $impactFamilies
 */
#[ScopedBy(UserChurchDataOnly::class)]
class Activity extends Model
{
	use GenerateUniqueSlugTrait, CountsRelationships;

//	protected $guarded = ['slug', 'created_at', 'updated_at', 'id'];

	protected $fillable = [
		'status',
		'name',
		'program_id',
		'content',
		'youtube',
		'instagram',
		'facebook',
		'location_id',
		'date',
		'end_datetime',
		'church_id',
		'room_id',
		'is_online',
		'is_in_person',
		'slug',
		'updated_at',
		'created_at',
		'published_by',
		'published_at'
	];

	protected $casts = [
		'date' => 'datetime',
		'end_datetime' => 'datetime',
		'published_at' => 'datetime',
		'is_online' => "boolean",
		'is_in_person' => "boolean",
		'status' => ActivityStatusEnum::class
	];

	protected $attributes = [
		'status' => ActivityStatusEnum::COMING,
	];

	public function program(): BelongsTo
	{
		return $this->belongsTo(Program::class);
	}

	public function location(): BelongsTo
	{
		return $this->belongsTo(Location::class);
	}

	public function church(): BelongsTo
	{
		return $this->belongsTo(Church::class);
	}

	public function reservations(): HasMany
	{
		return $this->hasMany(TrajetUser::class);
	}


	public function image(): MorphOne
	{
		return $this->morphOne(Image::class, 'imageable');
	}

	public function getLongitude(): float
	{
		return str($this->getAttribute('maps_location'))->after(',')->toFloat();
	}

	public function getLatitude(): float
	{
		return str($this->getAttribute('maps_location'))->before(',')->toFloat();
	}

	public function departments(): HasMany
	{
		return $this->activityables()->where("activityable_type", Department::class);
	}

	public function activityables(): HasMany
	{
		return $this->hasMany(Activityable::class);
	}

	public function impactFamilies(): HasMany
	{
		return $this->activityables()->where("activityable_type", ImpactFamily::class);
	}

	public function churches(): MorphToMany
	{
		return $this->morphedByMany(Church::class, 'activityable', 'activityable');
	}

	public function room(): BelongsTo
	{
		return $this->belongsTo(Room::class, "room_id");
	}

	public function activeTrajets(): HasMany
	{
		return $this->trajets()
			->whereNull('ended_at')
//			->whereColumn('places', '>', 'given_places') // Syntaxe SQL
			->whereRaw(['$expr' => ['$gt' => ['$places', '$given_places']]]);
	}

	public function trajets(): HasMany
	{
		return $this->hasMany(Trajet::class);
	}

	public function publishedBy(): BelongsTo
	{
		return $this->belongsTo(Admin::class, 'published_by');
	}

	public function extractDepartments(): Builder
	{
		return Department::query()->whereIn('id', $this->departments->pluck('activityable_id'));
	}

	public function extractImpactFamilies(): Builder
	{
		return ImpactFamily::query()->whereIn('id', $this->impactFamilies->pluck('activityable_id'));
	}
}
