<?php

namespace App\Models;

use App\Enums\LocaleEnum;
use App\Traits\Routing\GenerateUniqueSlugTrait;
use Illuminate\Database\Eloquent\Collection;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\HasOne;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;

/**
 * @property Collection<array-key, User> $validated
 * @property Department $department
 * @property Department $leadOf
 * @property Church $church
 */
class Admin extends Authenticatable
{
	use Notifiable;
	use GenerateUniqueSlugTrait;

	protected $fillable = [
		'firstname',
		'lastname',
		'email',
		'phone',
		'password',
		'locale',
		'department_id',
        'church_id'
	];

	protected $hidden = [
		'password',
		'remember_token',
	];

	protected $casts = [
		'email_verified_at' => 'datetime',
		'locale' => LocaleEnum::class
	];

	public function getFullName(): string
	{
		return $this->getAttribute('lastname') . ' ' . $this->getAttribute('firstname');
	}

	public function validated(): HasMany
	{
		return $this->hasMany(User::class);
	}

	public function department(): BelongsTo
	{
		return $this->belongsTo(Department::class);
	}

	public function leadOf(): HasOne
	{
		return $this->hasOne(Department::class, 'admin_id');
	}

	public function church(): BelongsTo
	{
		return $this->belongsTo(Church::class);
	}
}
