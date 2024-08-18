<?php

namespace App\Models;

use App\Enums\TypeImageEnum;
use App\Traits\Routing\GenerateUniqueSlugTrait;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\MorphMany;

class Vehicle extends Model
{

	use GenerateUniqueSlugTrait;

	protected $guarded = ['id', 'slug', 'created_at', 'updated_at'];

	public function user(): BelongsTo
	{
		return $this->belongsTo(User::class);
	}

	public function images(): MorphMany
	{
		return $this->morphMany(Image::class, 'imageable');
	}
}
