<?php

namespace App\Models;

use App\Traits\Routing\{GenerateUniqueSlugTrait, ModelsSlugKeyTrait};
use Illuminate\Database\Eloquent\{Collection, Model};
use Illuminate\Database\Eloquent\Relations\{BelongsTo, HasMany, MorphMany};

/**
 * @property Program $program
 * @property Location $location
 * @property Collection<array-key, Trajet> $trajets
 * @property Collection<array-key, Image> $images
 */
class Activity extends Model
{
	use ModelsSlugKeyTrait, GenerateUniqueSlugTrait;

	protected $fillable = [
		'name',
		'church_id',
		'program_id',
		'content',
		'location_id',
		'maps_location',
		'video'
	];

	public function program(): BelongsTo
	{
		return $this->belongsTo(Program::class);
	}

	public function trajets(): HasMany
	{
		return $this->hasMany(Trajet::class);
	}

	public function images(): MorphMany
	{
		return $this->morphMany(Image::class, 'owner');
	}

	public function location(): BelongsTo
	{
		return $this->belongsTo(Location::class);
	}

}

