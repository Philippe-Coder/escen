<?php

namespace App\Models;

use App\Traits\CountsRelationships;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Collection;
use Illuminate\Database\Eloquent\Concerns\HasUuids;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use MongoDB\Laravel\Eloquent\Model;

/**
 * @property Collection<array-key, Admin> $holders
 */
class Title extends Model
{
	use HasUuids, CountsRelationships;

	protected $fillable = ['name', 'uuid'];

	protected $keyType = "string";

	protected $primaryKey = "uuid";

	protected static function booted(): void
	{
		static::addGlobalScope('orderTitleByName', fn(Builder $builder) => $builder->orderBy('name'));
	}

	public function holders(): BelongsToMany
	{
		return $this->belongsToMany(Admin::class);
	}
}
