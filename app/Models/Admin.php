<?php

namespace App\Models;

use App\Traits\AuthenticatableMethodsTrait;
use Illuminate\Contracts\Auth\Authenticatable;
use App\Enums\{LocaleEnum, TypeRoleEnum};
use App\Mail\UserPasswordResetLinkMail;
use App\Traits\Routing\GenerateUniqueSlugTrait;
use Illuminate\Contracts\Auth\CanResetPassword;
use Illuminate\Database\Eloquent\Collection;
use Illuminate\Database\Eloquent\Relations\{BelongsTo, BelongsToMany, HasMany, HasOne};
use Illuminate\Notifications\Notifiable;
use Illuminate\Support\Facades\Mail;
use MongoDB\Laravel\Eloquent\Model;

/**
 * @property Collection<array-key, User> $validated
 * @property Collection<array-key, Title> $titles
 * @property Department $department
 * @property Department $administeredDepartment
 * @property Church $church
 * @property Church $administratorOf
 * @property LocaleEnum $locale
 * @property TypeRoleEnum $role
 */
class Admin extends Model implements CanResetPassword, Authenticatable
{
	use Notifiable;
	use GenerateUniqueSlugTrait, AuthenticatableMethodsTrait;

	protected $guarded = ['id', 'created_at', 'updated_at', 'slug'];

	protected $hidden = [
		'password',
		'remember_token',
	];

	protected $casts = [
		'email_verified_at' => 'datetime',
		'locale' => LocaleEnum::class,
		'role' => TypeRoleEnum::class
	];

	public function validated(): HasMany
	{
		return $this->hasMany(User::class);
	}

	/**
	 * Le département auquel appartient l'admin
	 * @return BelongsTo
	 */
	public function department(): BelongsTo
	{
		return $this->belongsTo(Department::class);
	}

	/**
	 * Retourne la relation du département dont il est le responsable
	 * @return HasOne
	 */
	public function administeredDepartment(): HasOne
	{
		return $this->hasOne(Department::class, 'admin_id');
	}

	/**
	 * Retourne la relation du département dont il est le responsable
	 * @return HasOne
	 */
	public function administeredImpactFamily(): HasOne
	{
		return $this->hasOne(ImpactFamily::class, 'admin_id');
	}

	/**
	 * Retour la relation d'accès à l'église dont il est le pasteur
	 * @return HasOne
	 */
	public function administratedChurch(): HasOne
	{
		return $this->hasOne(Church::class);
	}

	public function church(): BelongsTo
	{
		return $this->belongsTo(Church::class);
	}

	public function titles(): BelongsToMany
	{
		return $this->belongsToMany(Title::class)->using(AdminTitle::class);
	}

	public function adminTitles(): HasMany
	{
		return $this->hasMany(AdminTitle::class);
	}

	public function fromMyChurch(): Collection
	{
		return self::query()
			->where('church_id', $this->getAttribute('church_id'))
			->whereNot('id', $this->getAttribute('id'))
			->get();
	}

	public function sendPasswordResetNotification($token): void
	{
		Mail::to($this)->send(new UserPasswordResetLinkMail(
			$this->getFullName(),
			$this->getEmailForPasswordReset(),
			$token,
			$this->locale
		));
	}

	public function getFullName(): string
	{
		return $this->getAttribute('lastname') . ' ' . $this->getAttribute('firstname');
	}

	public function impactFamily(): BelongsTo
	{
		return $this->belongsTo(ImpactFamily::class);
	}
}
