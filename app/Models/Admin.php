<?php

namespace App\Models;

use App\Mail\UserPasswordResetLinkMail;
use Illuminate\Contracts\Auth\CanResetPassword;
use Illuminate\Support\Facades\Mail;
use App\Enums\{LocaleEnum, TypeRoleEnum};
use App\Traits\Routing\GenerateUniqueSlugTrait;
use Illuminate\Database\Eloquent\Collection;
use Illuminate\Database\Eloquent\Relations\{BelongsTo, HasMany, HasOne};
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;

/**
 * @property Collection<array-key, User> $validated
 * @property Department $department
 * @property Department $leadOf
 * @property Church $church
 * @property Church $administratorOf
 * @property LocaleEnum $locale
 */
class Admin extends Authenticatable implements CanResetPassword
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
		'locale' => LocaleEnum::class,
		'role' => TypeRoleEnum::class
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

	/**
	 * Retourne la relation du département dont il est le responsable
	 * @return HasOne
	 */
	public function leadOf(): HasOne
	{
		return $this->hasOne(Department::class, 'admin_id');
	}

	public function church(): BelongsTo
	{
		return $this->belongsTo(Church::class);
	}

	/**
	 * Retour la relation d'accès à l'église dont il est le pasteur
	 * @return HasOne
	 */
	public function administratorOf(): HasOne
	{
		return $this->hasOne(Church::class);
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
}
