<?php

namespace App\Models;

// use Illuminate\Contracts\Auth\MustVerifyEmail;
use App\Enums\LocaleEnum;
use App\Traits\Routing\GenerateUniqueSlugTrait;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\MorphMany;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use Laravel\Sanctum\HasApiTokens;

/**
 * @property LocaleEnum $locale
 */
class User extends Authenticatable
{
	use HasApiTokens, HasFactory, Notifiable;

	use GenerateUniqueSlugTrait;

	/**
	 * The attributes that are mass assignable.
	 *
	 * @var array<int, string>
	 */
	protected $fillable = [
		'firstname',
		'lastname',
		'email',
		'phone',
		'password',
		'locale'
	];

	/**
	 * The attributes that should be hidden for serialization.
	 *
	 * @var array<int, string>
	 */
	protected $hidden = [
		'password',
		'remember_token',
	];

	/**
	 * The attributes that should be cast.
	 *
	 * @var array<string, string>
	 */
	protected $casts = [
		'email_verified_at' => 'datetime',
		'locale' => LocaleEnum::class
	];

	public function vehicles(): HasMany
	{
		return $this->hasMany(Vehicle::class);
	}

	public function trajets(): BelongsToMany
	{
		return $this->belongsToMany(Trajet::class);
	}

	public function getUserFullName(): string
	{
		return $this->getAttribute('lastname') . ' ' . $this->getAttribute('firstname');
	}

	public function images(): MorphMany
	{
		return $this->morphMany(Image::class, 'owner');
	}
}

