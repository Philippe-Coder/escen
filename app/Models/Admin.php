<?php

namespace App\Models;

use App\Enums\{GenderEnum, LocaleEnum, TypeRoleEnum};
use App\Mail\UserPasswordResetLinkMail;
use App\Traits\CountsRelationships;
use App\Traits\Routing\GenerateUniqueSlugTrait;
use Illuminate\Contracts\Auth\CanResetPassword;
use Illuminate\Database\Eloquent\Collection;
use Illuminate\Database\Eloquent\Relations\{BelongsTo, BelongsToMany, HasMany, HasOne};
use Illuminate\Notifications\Notifiable;
use Illuminate\Support\Facades\Mail;
use MongoDB\Laravel\Auth\User as Authenticatable;
use MongoDB\Laravel\Eloquent\Model;

/**
 * @property Collection<array-key, User> $validated
 * @property Collection<array-key, Title> $titles
 * @property Collection<array-key, Historical> $historicals
 * @property Department $department
 * @property Department $administeredDepartment
 * @property Church $church
 * @property Church $administratorOf
 * @property User $linkedUserAccount
 * @property LocaleEnum $locale
 * @property GenderEnum $gender
 * @property TypeRoleEnum $role
 */
class Admin extends Authenticatable implements CanResetPassword
{
	use Notifiable;
	use GenerateUniqueSlugTrait, CountsRelationships;

	protected $guarded = ['id', 'created_at', 'updated_at', 'slug'];

	protected $hidden = [
		'password',
		'remember_token',
	];

	protected $casts = [
		'email_verified_at' => 'datetime',
		'locale' => LocaleEnum::class,
		'role' => TypeRoleEnum::class,
		'gender' => GenderEnum::class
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
		return $this->belongsToMany(Title::class);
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

	public function leadingFamilies(): BelongsToMany
	{
		return $this->belongsToMany(ImpactFamily::class, null, null, 'coLeaders');
	}

	public function currentChurch(): BelongsTo
	{
		return $this->belongsTo(Church::class, 'current_church');
	}

	public function historicals(): HasMany
	{
		return $this->hasMany(Historical::class, 'user_id');
	}

	/**
	 * Écraser certaines informations du compte utilisateur
	 * @return void
	 */
	public function syncUserLinkedAccountData(): void
	{
		Model::withoutTimestamps(function () {
			$this->linkedUserAccount()->update([
				'impact_family_id' => $this->impact_family_id,
				'department_id' => $this->department_id,
				'church_id' => $this->church_id
			]);
		});
	}

	public function linkedUserAccount(): BelongsTo
	{
		return $this->belongsTo(User::class, 'linked_user_account_id');
	}
}
