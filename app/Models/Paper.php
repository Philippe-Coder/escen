<?php

namespace App\Models;

use App\Enums\VehiclePaperEnum;
use App\Traits\Routing\GenerateUniqueSlugTrait;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\MorphOne;

/**
 * @property Image $image
 */
class Paper extends Model
{
	use GenerateUniqueSlugTrait;

	protected $casts = [
		'type' => VehiclePaperEnum::class,
		'is_valide' => 'bool',
		'expiration_date' => 'datetime',
		'issue_date' => 'datetime',
	];

	protected $guarded = [
		'id', 'created_at', 'updated_at'
	];

	public function hasSlugBaseKeyProvider(): bool
	{
		return false;
	}

	public function image(): MorphOne
	{
		return $this->morphOne(Image::class, 'imageable');
	}
}
