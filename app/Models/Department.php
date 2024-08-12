<?php

namespace App\Models;

use App\Traits\Routing\GenerateUniqueSlugTrait;
use Illuminate\Database\Eloquent\Collection;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

/**
 * @property Collection<array-key, User> $stars
 * @property User $responsable
 */
class Department extends Model
{
	use GenerateUniqueSlugTrait;

	protected $fillable = ['name', 'user_id', 'church_id'];

	public $timestamps = false;

	public function responsable(): BelongsTo
	{
		return $this->belongsTo(User::class, 'user_id');
	}

	//	public function stars(): HasMany
	//	{
	//		return $this->hasMany(User::class);
	//	}
}
