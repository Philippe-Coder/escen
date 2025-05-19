<?php

namespace App\Models;

use App\Casts\MessageEncryptedContentCast;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Relations\{BelongsTo};
use MongoDB\Laravel\Eloquent\Model;

/**
 * @property User $author
 * @property Trajet $trajet
 * @property string $content
 */
class Message extends Model
{
	public $timestamps = false;

	protected $guarded = false;

	protected $with = ['author' => [
		'profilePictureInstance',
		'church'
	]];

	protected $casts = [
		'created_at' => 'datetime',
//		'content' => MessageEncryptedContentCast::class,
	];

	protected static function booted(): void
	{
		static::addGlobalScope('fromLatest', fn(Builder $builder) => $builder->orderByDesc('created_at'));
	}

	public function author(): BelongsTo
	{
		return $this->belongsTo(User::class, 'user_id');
	}

	public function box(): BelongsTo
	{
		return $this->belongsTo(Box::class);
	}

	public function target(): BelongsTo
	{
		return $this->belongsTo(static::class, 'target_id');
	}
}
