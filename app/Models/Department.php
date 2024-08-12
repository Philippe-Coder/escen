<?php

namespace App\Models;

use App\Traits\Routing\GenerateUniqueSlugTrait;
use App\Traits\Routing\ModelsSlugKeyTrait;
use Illuminate\Database\Eloquent\Collection;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

/**
 * @property Collection<array-key, User> $stars
 * @property User $responsable
 */
class Department extends Model
{
	use GenerateUniqueSlugTrait;

	protected $fillable = ['name', 'user_id'];

	public $timestamps = false;

	public function responsable(): BelongsTo
	{
		return $this->belongsTo(User::class);
	}

//	public function stars(): HasMany
//	{
//		return $this->hasMany(User::class);
//	}
}
