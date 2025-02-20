<?php

namespace App\Models;

use App\Traits\CountsRelationships;
use Illuminate\Database\Eloquent\Collection;
use Illuminate\Database\Eloquent\Concerns\HasUuids;
use Illuminate\Database\Eloquent\Relations\{BelongsTo, BelongsToMany, HasMany, HasOne};
use MongoDB\Laravel\Eloquent\Model;

/**
 * @property Trajet $trajet
 * @property Collection<array-key, User> $users
 * @property Collection<array-key, Message> $messages
 * @property Message $lastMessage
 */
class Box extends Model
{
	use HasUuids, CountsRelationships;

	public $timestamps = false;

	protected $guarded = false;

	protected $keyType = "string";

	protected $primaryKey = "uuid";

	public function trajet(): BelongsTo
	{
		return $this->belongsTo(Trajet::class);
	}

	public function messages(): HasMany
	{
		return $this->hasMany(Message::class);
	}

	public function users(): BelongsToMany
	{
		return $this->belongsToMany(User::class)->using(BoxUser::class);
	}

	public function lastMessage(): HasOne
	{
		return $this->hasOne(Message::class)->latest();
	}

	public function boxUsers(): HasMany
	{
		return $this->hasMany(BoxUser::class);
	}

	public function activity(): BelongsTo
	{
		return $this->belongsTo(Activity::class);
	}
}
