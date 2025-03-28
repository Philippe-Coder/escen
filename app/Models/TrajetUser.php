<?php

namespace App\Models;

use App\Enums\DemandeStatutEnum;
use App\Traits\Routing\GenerateUniqueSlugTrait;
use Illuminate\Database\Eloquent\Casts\Attribute;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasOne;
use MongoDB\Laravel\Eloquent\Model;

/**
 * @property User $appliquant
 * @property User $user
 * @property Trajet $trajet
 * @property DemandeStatutEnum $status
 */
class TrajetUser extends Model
{

	use GenerateUniqueSlugTrait;

	public $timestamps = false;

	protected $guarded = ['slug', 'id'];

	protected $casts = [
		'status' => DemandeStatutEnum::class,
		'departure_time' => 'datetime',
		'created_at' => 'datetime',
		'updated_at' => 'datetime',
		'places' => 'integer',
		'appliquant_rate' => 'float', // Note donnée par le passager
		'initiator_rate' => 'float', // Note donnée par l'initiateur
	];

	protected $attributes = [
		'updated_at' => null,
	];

	public function appliquant(): BelongsTo
	{
		return $this->user();
	}

	public function user(): BelongsTo
	{
		return $this->belongsTo(User::class, 'user_id');
	}

	public function trajet(): BelongsTo
	{
		return $this->belongsTo(Trajet::class);
	}

	public function getGiver(): null|User
	{
		return $this->trajet->initiator;
	}

	public function boxUser(): HasOne
	{
		return $this->hasOne(BoxUser::class);
	}

	public function infos(): Attribute
	{
		return Attribute::make(
			get: fn ($value, $attributes) => $value
		);
	}
}
