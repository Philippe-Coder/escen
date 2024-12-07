<?php

namespace App\Models;

use App\Models\Scopes\UserChurchDataOnly;
use App\Traits\Routing\GenerateUniqueSlugTrait;
use Illuminate\Database\Eloquent\Attributes\ScopedBy;
use Illuminate\Database\Eloquent\Collection;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\MorphMany;
use Illuminate\Database\Eloquent\Relations\MorphToMany;

/**
 * @property Collection<array-key, User> $stars
 * @property User $leader
 */
#[ScopedBy(UserChurchDataOnly::class)]
class Department extends Model
{
	use GenerateUniqueSlugTrait;

	protected $fillable = ['name', 'admin_id', 'church_id', 'acronym'];

	public $timestamps = false;

	public function leader(): BelongsTo
	{
		return $this->belongsTo(Admin::class, 'admin_id');
	}

	public function stars(): HasMany
	{
		return $this->hasMany(Admin::class, 'department_id');
	}

	public function activities(): MorphToMany
	{
		return $this->morphedByMany(Activity::class, 'activityable', 'activityable')->using(Activityable::class);
	}
}
