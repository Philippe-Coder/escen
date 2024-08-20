<?php

namespace App\Models;

use App\Enums\TypeTrajetEnum;
use App\Models\Scopes\UserChurchDataOnly;
use Illuminate\Database\Eloquent\Attributes\ScopedBy;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Illuminate\Database\Eloquent\Relations\HasMany;
use PhpParser\Node\Expr\Cast;

#[ScopedBy(UserChurchDataOnly::class)]
class Trajet extends Model
{
	protected $guarded = [];
	protected $casts = [
		'places' => 'integer',
		'departure_time' => 'integer',
		'trajet' => TypeTrajetEnum::class,
	];

	public function activity(): BelongsTo
	{
		return $this->belongsTo(Activity::class);
	}

	public function  users(): BelongsToMany
	{
		return $this->belongsToMany(User::class);
	}

	public function trajetUsers(): HasMany
	{
		return $this->hasMany(TrajetUser::class);
	}
}
