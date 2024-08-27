<?php

namespace App\Models;

use App\Enums\{TypeVehicleEnum, VehiclePaperEnum, VehicleValidationStatutEnum};
use App\Traits\Routing\GenerateUniqueSlugTrait;
use Illuminate\Database\Eloquent\{Builder, Collection, Model};
use Illuminate\Database\Eloquent\Relations\{BelongsTo, HasMany, HasOne, MorphOne};

/**
 * @property User $user
 * @property Collection<array-key, Trajet> $trajets
 * @property Collection<array-key, Paper> $papers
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

	public function image(): MorphOne
	{
		return $this->morphOne(Image::class, 'imageable');
	}

	public function getImage(): Model|Image
	{
		return $this->image()->first();
	}

	public function trajets(): HasMany
	{
		return $this->hasMany(Trajet::class);
	}

	public function tvm(): HasOne
	{
		return $this->hasOne(Paper::class)->where('type', VehiclePaperEnum::TVM);
	}

	public function assurance(): HasOne
	{
		return $this->hasOne(Paper::class)->where('type', VehiclePaperEnum::ASSURANCE);
	}

	public function carteGrise(): HasOne
	{
		return $this->hasOne(Paper::class)->where('type', VehiclePaperEnum::CARTE_GRISE);
	}

	public function papers(): HasMany
	{
		return $this->hasMany(Paper::class);
	}

	protected static function booted()
	{
		self::addGlobalScope('fromMyChurch', function (Builder $builder) {
			$builder->whereRelation('user', function (Builder $builder) {
				$builder->where('church_id', auth()->user()->church_id);
			});
		});
	}
}
