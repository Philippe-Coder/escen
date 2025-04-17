<?php

namespace App\Models;

use App\Models\Scopes\UserChurchDataOnly;
use App\Traits\CountsRelationships;
use App\Traits\Routing\GenerateUniqueSlugTrait;
use Illuminate\Database\Eloquent\Attributes\ScopedBy;
use Illuminate\Database\Eloquent\Collection;
use MongoDB\Laravel\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\MorphMany;
use Illuminate\Database\Eloquent\Relations\MorphToMany;
use MongoDB\Laravel\Relations\BelongsToMany;

/**
 * @property Collection<array-key, User> $userMembers
 * @property Collection<array-key, User> $adminMembers
 * @property Church $church
 * @property Admin $leader
 * @property Location $location
 */
#[ScopedBy(UserChurchDataOnly::class)]
class ImpactFamily extends Model
{
	use GenerateUniqueSlugTrait, CountsRelationships;

	protected $guarded = ['id', 'slug', 'created_at', 'updated_at'];

	public function leader(): BelongsTo
	{
		return $this->belongsTo(Admin::class, 'admin_id');
	}

	public function church(): BelongsTo
	{
		return $this->belongsTo(Church::class);
	}

	public function location(): BelongsTo
	{
		return $this->belongsTo(Location::class);
	}

	public function getAllMembers(): Collection
	{
		return $this->adminMembers->add($this->userMembers);
	}

	public function getAllMembersWithColumns(string|array $columns = ['slug', 'firstname', 'lastname']): Collection
	{
		$adminMembers = $this->adminMembers()->get($columns)->each(fn($admin) => $admin->type = 'admin');
		$appUsers = $this->userMembers()->get($columns)->each(fn($user) => $user->type = 'app-user');
		return $adminMembers->add($appUsers)->groupBy('type');
	}

	public function adminMembers(): HasMany
	{
		return $this->hasMany(Admin::class);
	}

	public function userMembers(): HasMany
	{
		return $this->hasMany(User::class);
	}

	public function getAllMembersCount(): int
	{
		return $this->adminMembers()->count() + $this->userMembers()->count();
	}

	public function activities(): MorphToMany
	{
		return $this->morphToMany(Activity::class, 'parentable');
	}

	public function coLeaderAdmins(): BelongsToMany
	{
		return $this->belongsToMany(Admin::class, null, 'coLeaders');
	}
}
