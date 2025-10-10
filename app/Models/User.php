<?php

namespace App\Models;

// use Illuminate\Contracts\Auth\MustVerifyEmail;
use App\Enums\{GenderEnum, LocaleEnum, PaperEnum, TypeImageEnum, UserValidationStatutEnum};
use App\Mail\UserPasswordResetLinkMail;
use App\Models\Scopes\UserChurchDataOnly;
use App\Traits\CountsRelationships;
use App\Traits\Routing\{FillDeletedModelColumnsTrait, GenerateUniqueSlugTrait};
use Illuminate\Contracts\Auth\CanResetPassword;
use Illuminate\Database\Eloquent\Attributes\ScopedBy;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\{BelongsTo, BelongsToMany, HasMany, HasManyThrough, MorphMany, MorphOne};
use Illuminate\Notifications\DatabaseNotificationCollection;
use Illuminate\Notifications\Notifiable;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\Mail;
use Laravel\Sanctum\HasApiTokens;
use MongoDB\Laravel\Auth\User as Authenticatable;

//use Illuminate\Foundation\Auth\User as Authenticatable;

/**
 * @property LocaleEnum $locale
 * @property GenderEnum $gender
 * @property Paper $idCard
 * @property Paper $driverLicence
 * @property DatabaseNotificationCollection $notifications
 * @property Image $profilePictureInstance
 * @property Collection<array-key, Vehicle> $vehicles
 * @property Collection<array-key, Paper> $papers
 * @property Admin $linkedAdminAccount
 */
#[ScopedBy(UserChurchDataOnly::class)]
class User extends Authenticatable implements CanResetPassword
{
	use HasApiTokens, HasFactory, Notifiable;

	use GenerateUniqueSlugTrait, FillDeletedModelColumnsTrait, CountsRelationships;

	public static array $deletableColumns = [
		'lastname', 'firstname', 'email', 'phone', 'password'
	];

	/**
	 * @var mixed|null
	 */
	public mixed $getFullName;

	protected $guarded = ['id', 'created_at', 'updated_at'];

	protected $hidden = [
		'password',
		'remember_token',
	];

	protected $attributes = [
		'initiator_score_sum' => 0,
		'initiator_score_count' => 0,
		'appliquant_score_sum' => 0,
		'appliquant_score_count' => 0,
		'active' => true,
	];

	protected $casts = [
		'email_verified_at' => 'datetime',
		'can_update_profile' => 'boolean',
		'validated_at' => 'datetime',
		'active' => 'boolean',
		'locale' => LocaleEnum::class,
		'gender' => GenderEnum::class,
		'status' => UserValidationStatutEnum::class,
		'initiator_score_sum' => "double",
		'initiator_score_count' => "double",
		'appliquant_score_sum' => "double",
		'appliquant_score_count' => "double"
	];

	public function vehicles(): HasMany
	{
		return $this->hasMany(Vehicle::class);
	}

	/**
	 * Les trajets initiés par l'utilisateur
	 * @return HasMany
	 */
	public function trajets(): HasMany
	{
		return $this->hasMany(Trajet::class);
	}

	/**
	 * Le département auquel appartient l'utilisateur
	 * @return BelongsTo
	 */
	public function department(): BelongsTo
	{
		return $this->belongsTo(Department::class);
	}

	/**
	 * L'église à laquelle appartient l'utilisateur
	 * @return BelongsTo
	 */
	public function church(): BelongsTo
	{
		return $this->belongsTo(Church::class, 'church_id');
	}

	public function idCardImages(): MorphMany|null
	{
		return $this->idCard->first()?->images();
	}

	public function images(): MorphMany
	{
		return $this->morphMany(Image::class, 'imageable');
	}

	public function idCard(): MorphMany
	{
		return $this->papers()->where('type', PaperEnum::CNI);
	}

	public function papers(): null|Model|MorphMany
	{
		return $this->morphMany(Paper::class, 'identifiable');
	}

	public function driverLicenceImages(): null|MorphMany
	{
		return $this->driverLicence->first()?->images();
	}

	public function driverLicence(): MorphMany
	{
		return $this->papers()->where('type', PaperEnum::DRIVER_LICENSE);
	}

	public function validator(): BelongsTo
	{
		return $this->belongsTo(Admin::class, 'admin_id');
	}

	public function reservations(): HasMany
	{
		return $this->trajetUsers();
	}

	public function trajetUsers(): HasMany
	{
		return $this->hasMany(TrajetUser::class);
	}

	/**
	 * Retourne la liste des propositions de trajet faites par l'utilisateur
	 * @return HasMany
	 */
	public function propositions(): HasMany
	{
		return $this->hasMany(Trajet::class, 'user_id');
	}

	public function getHasDefaultProfilePicture(): bool
	{
		$profilePic = $this->getProfilePicture();
		return $profilePic === 'user_profiles/default.png';
	}

	public function getProfilePicture(): null|string
	{
		return $this->getProfilePictureInstance()?->getAttribute('image_path');
	}

	public function getProfilePictureInstance(): null|Model
	{
		return $this->profilePictureInstance()->first();
	}

	public function profilePictureInstance(): MorphOne
	{
		return $this->morphOne(Image::class, 'imageable')->where('type', TypeImageEnum::IMAGE);
	}

	public function setDefaultProfilePicture(): self
	{
		return tap($this, function () {
			$this->getProfilePictureInstance()
				->update([
					'image_path' => "user_profiles/default.png",
					'type' => TypeImageEnum::IMAGE
				]);
		});
	}

	public function sendPasswordResetNotification($token): void
	{
		Mail::to($this)->send(new UserPasswordResetLinkMail(
			$this->getFullName(),
			$this->getAttribute('email'),
			$token,
			$this->locale,
			"mobile"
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

	public function boxes(): BelongsToMany
	{
		return $this->belongsToMany(Box::class);
	}

	public function boxUsers(): HasMany
	{
		return $this->hasMany(BoxUser::class);
	}

	public function getDeviceTokens(): Collection
	{
		return $this->deviceTokens()->pluck('device_token');
	}

	public function deviceTokens(): MorphMany
	{
		return $this->morphMany(FcmDeviceToken::class, 'tokenable', null, 'tokenable_id');
	}

	public function linkedAdminAccount(): \MongoDB\Laravel\Relations\BelongsTo
	{
		return $this->belongsTo(Admin::class, 'admin_account_id');
	}

	public function tripParticipations(): BelongsToMany
	{
		return $this->belongsToMany(Trajet::class)->using(TrajetUser::class);
	}

	public function receivedPropositions(): HasManyThrough
	{
		return $this->hasManyThrough(TrajetUser::class, Trajet::class);
	}

	/**
	 * Vérifier si l'utilisateur est actif
	 */
	public function isActive(): bool
	{
		return $this->active === true;
	}

	/**
	 * Activer le compte utilisateur
	 */
	public function activate(): bool
	{
		return $this->update(['active' => true]);
	}

	/**
	 * Désactiver le compte utilisateur
	 */
	public function deactivate(): bool
	{
		return $this->update(['active' => false]);
	}

	/**
	 * Basculer l'état d'activation du compte
	 */
	public function toggleActive(): bool
	{
		return $this->update(['active' => !$this->active]);
	}
}
