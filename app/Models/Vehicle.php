<?php

namespace App\Models;

use App\Enums\{TypeImageEnum, TypeVehicleEnum, VehicleValidationStatutEnum};
use App\Traits\Routing\GenerateUniqueSlugTrait;
use Illuminate\Database\Eloquent\{Collection, Model};
use Illuminate\Database\Eloquent\Relations\{BelongsTo, HasMany, MorphMany};

/**
 * @property User $user
 * @property Collection<array-key, Trajet> $trajets
 * @property Collection<array-key, Image> $images
 */
class Vehicle extends Model
{

	use GenerateUniqueSlugTrait;

	protected $guarded = ['id', 'slug', 'created_at', 'updated_at'];

	protected $casts = [
		'type' => TypeVehicleEnum::class,
		'validated_at' => 'datetime',
		'places' => 'integer',
		'status' => VehicleValidationStatutEnum::class
	];

	public function user(): BelongsTo
	{
		return $this->belongsTo(User::class);
	}

	public function images(): MorphMany
	{
		return $this->morphMany(Image::class, 'imageable');
	}

	public function getImage(): Model|Image
	{
		return $this->images()->firstWhere('type', TypeImageEnum::IMAGE);
	}

	public function trajets(): HasMany
	{
		return $this->hasMany(Trajet::class);
	}
}
