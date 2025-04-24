<?php

namespace App\Models;

use App\Models\Scopes\UserChurchDataOnly;
use App\Traits\CountsRelationships;
use App\Traits\Routing\GenerateUniqueSlugTrait;
use Illuminate\Database\Eloquent\Attributes\ScopedBy;
use Illuminate\Database\Eloquent\Collection;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\MorphToMany;
use MongoDB\Laravel\Eloquent\Model;

/**
 * @property string $name
 * @property Collection<array-key, User> $stars
 * @property User $leader
 * @property Church $church
 */
#[ScopedBy(UserChurchDataOnly::class)]
class Department extends Model
{
	use GenerateUniqueSlugTrait, CountsRelationships;

	public $timestamps = false;
	protected $fillable = ['name', 'admin_id', 'church_id', 'acronym'];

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

	public function church(): BelongsTo
	{
		return $this->belongsTo(Church::class);
	}
}
