<?php

namespace App\Models;

// use Illuminate\Contracts\Auth\MustVerifyEmail;
use App\Models\Scopes\UserChurchDataOnly;
use Illuminate\Database\Eloquent\Attributes\ScopedBy;
use App\Enums\{LocaleEnum, TypeImageEnum};
use App\Traits\Routing\GenerateUniqueSlugTrait;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\{BelongsTo, BelongsToMany, HasMany, MorphMany};
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use Laravel\Sanctum\HasApiTokens;

/**
 * @property LocaleEnum $locale
 */
#[ScopedBy(UserChurchDataOnly::class)]
class User extends Authenticatable
{
	use HasApiTokens, HasFactory, Notifiable;

	use GenerateUniqueSlugTrait;

	protected $fillable = [
		'firstname',
		'lastname',
		'email',
		'phone',
		'password',
		'locale',
		'department_id',
		'church_id',
		'validated_at',
		'admin_id'
	];

	protected $hidden = [
		'password',
		'remember_token',
	];

	protected $casts = [
		'email_verified_at' => 'datetime',
		'validated_at' => 'datetime',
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

	public function getFullName(): string
	{
		return $this->getAttribute('lastname') . ' ' . $this->getAttribute('firstname');
	}

	public function images(): MorphMany
	{
		return $this->morphMany(Image::class, 'imageable');
	}

	public function department(): BelongsTo
	{
		return $this->belongsTo(Department::class);
	}

	public function church(): BelongsTo
	{
		return $this->belongsTo(Church::class, 'church_id');
	}

	public function cardImage(): null|Model|MorphMany
	{
		return $this->images()->where('type', TypeImageEnum::CNI)->limit(1);
	}

	public function getIdCardImage(): null|string
	{
		return $this->cardImage()->first()?->getAttribute('image_path');
	}
}

