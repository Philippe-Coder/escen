<?php

namespace App\Models;

use App\Traits\Routing\GenerateUniqueSlugTrait;
use App\Traits\Routing\ModelsSlugKeyTrait;
use Illuminate\Database\Eloquent\Collection;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

/**
 * @property Collection<array-key, Program> $programs
 * @property User $responsable
 */
class Church extends Model
{
	use GenerateUniqueSlugTrait, ModelsSlugKeyTrait;

	protected $fillable = ['user_id', 'name'];

	public function responsable(): BelongsTo
	{
		return $this->belongsTo(User::class, 'user_id');
	}

	public function programs(): HasMany
	{
		return $this->hasMany(Program::class);
	}
}
