<?php

namespace App\Models;

use App\Enums\DemandeStatutEnum;
use App\Traits\Routing\GenerateUniqueSlugTrait;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\Pivot;

/**
 * @property User $appliquant
 * @property Trajet $trajet
 */
class TrajetUser extends Pivot
{

	use GenerateUniqueSlugTrait;

	protected $guarded = ['slug', 'created_at', 'updated_at', 'id'];

	protected $casts = [
		'status' => DemandeStatutEnum::class
	];

	public function appliquant(): BelongsTo
	{
		return $this->belongsTo(User::class, 'user_id');
	}

	public function trajet(): BelongsTo
	{
		return $this->belongsTo(Trajet::class);
	}

	public function user(): BelongsTo
	{
		return $this->appliquant();
	}

	public function getGiver(): null|User
	{
		return $this->trajet->initiator;
	}
}
