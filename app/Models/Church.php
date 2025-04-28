<?php

namespace App\Models;

use App\Traits\CountsRelationships;
use App\Traits\Routing\GenerateUniqueSlugTrait;
use Illuminate\Database\Eloquent\Collection;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\MorphMany;
use MongoDB\Laravel\Eloquent\Model;

/**
 * @property Collection<array-key, Program> $programs
 * @property Collection<array-key, Admin> $stars
 * @property Collection<array-key, Department> $departments
 * @property Collection<array-key, ImpactFamily> $impactFamilies
 * @property Admin $responsable
 */
class Church extends Model
{
	use GenerateUniqueSlugTrait, CountsRelationships;

	protected $fillable = ['admin_id', 'name', 'email', 'phone', 'address'];

	public function responsable(): BelongsTo
	{
		return $this->belongsTo(Admin::class, 'admin_id');
	}

	public function programs(): HasMany
	{
		return $this->hasMany(Program::class, "church_id", "_id");
	}

	public function departments(): HasMany
	{
		return $this->hasMany(Department::class);
	}

	public function impactFamilies(): HasMany
	{
		return $this->hasMany(ImpactFamily::class);
	}

	public function activities(): HasMany
	{
		return $this->hasMany(Activity::class);
	}

	public function stars(): HasMany
	{
		return $this->hasMany(Admin::class);
	}

	public function morphedActivities(): MorphMany
	{
		return $this->morphMany(Activity::class, 'parentable');
	}

	public function members(): HasMany
	{
		return $this->hasMany(User::class);
	}

	public function users(): HasMany
	{
		return $this->hasMany(User::class);
	}
}
