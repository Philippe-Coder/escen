<?php

namespace App\Models;

use App\Models\Scopes\UserChurchDataOnly;
use App\Traits\Routing\GenerateUniqueSlugTrait;
use Illuminate\Database\Eloquent\Attributes\ScopedBy;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

#[ScopedBy(UserChurchDataOnly::class)]
class ImpactFamily extends Model
{
	use GenerateUniqueSlugTrait;

	protected $guarded = ['id', 'slug', 'created_at', 'updated_at'];

	public function leader(): BelongsTo
	{
		return $this->belongsTo(User::class);
	}

	public function church(): BelongsTo
	{
		return $this->belongsTo(Church::class);
	}

	public function members(): HasMany
	{
		return $this->hasMany(User::class);
	}
}
