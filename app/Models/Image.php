<?php

namespace App\Models;

use App\Enums\TypeImageEnum;
use App\Traits\Routing\GenerateUniqueSlugTrait;
use Illuminate\Database\Eloquent\Relations\MorphTo;
use MongoDB\Laravel\Eloquent\Model;

/**
 * @property string $image_path
 * @property TypeImageEnum $type
 */
class Image extends Model
{
	use GenerateUniqueSlugTrait;

	protected $fillable = [
		'image_path',
		'imageable_type',
		'imageable_id',
		'type'
	];

	protected $attributes = [
		'type' => TypeImageEnum::IMAGE,
	];

	protected $casts = [
		'type' => TypeImageEnum::class
	];

	protected static function booted(): void
	{
		parent::booted();

		static::deleting(fn($image) => delete_file($image->image_path));
	}

	public function imageable(): MorphTo
	{
		return $this->morphTo();
	}
}
