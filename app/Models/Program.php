<?php

namespace App\Models;

use App\Enums\ProgramTypeEnum;
use App\Models\Scopes\UserChurchDataOnly;
use App\Traits\CountsRelationships;
use App\Traits\Routing\GenerateUniqueSlugTrait;
use Illuminate\Database\Eloquent\Attributes\ScopedBy;
use Illuminate\Database\Eloquent\Collection;
use Illuminate\Database\Eloquent\Relations\{BelongsTo, HasMany, MorphMany};
use MongoDB\Laravel\Eloquent\Model;

/**
 * @property Collection<array-key, Image> $images
 * @property Collection<array-key, Activity> $activities;
 */
#[ScopedBy(UserChurchDataOnly::class)]
class Program extends Model
{

	use GenerateUniqueSlugTrait, CountsRelationships;

	protected $fillable = [
		'name',
		'theme',
		'type',
		'church_id'
	];

	protected $casts = [
		'type' => ProgramTypeEnum::class
	];

	public function hasComplexSlug(): bool
	{
		return true;
	}

	public function typeProgramme(): BelongsTo
	{
		return $this->belongsTo(ProgramType::class);
	}

	public function activities(): HasMany
	{
		return $this->hasMany(Activity::class);
	}

	public function images(): MorphMany
	{
		return $this->morphMany(Image::class, 'imageable');
	}

	public function church(): BelongsTo
	{
		return $this->belongsTo(Church::class);
	}
}
