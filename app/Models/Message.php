<?php

namespace App\Models;

use App\Traits\Routing\GenerateUniqueSlugTrait;
use Illuminate\Database\Eloquent\Relations\{BelongsTo, Pivot};

/**
 * @property User $author
 * @property Trajet $trajet
 */
class Message extends Pivot
{
	use GenerateUniqueSlugTrait;

	protected $with = ['author:phone,firstname,lastname'];

	public function author(): BelongsTo
	{
		return $this->belongsTo(User::class);
	}

	public function trajet(): BelongsTo
	{
		return $this->belongsTo(Trajet::class);
	}
}
