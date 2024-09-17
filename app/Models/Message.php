<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Concerns\HasUuids;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\{BelongsTo};

/**
 * @property User $author
 * @property Trajet $trajet
 * @property string $content
 */
class Message extends Model
{
	use HasUuids;

	public $timestamps = false;

	protected $keyType = "string";

	protected $primaryKey = "uuid";

	protected $guarded = false;

	protected $with = ['author' => [
		'profilePictureInstance',
		'church'
	]];

	protected $casts = [
		'created_at' => 'datetime'
	];

	public function author(): BelongsTo
	{
		return $this->belongsTo(User::class, 'user_id');
	}

	public function box(): BelongsTo
	{
		return $this->belongsTo(Box::class);
	}
}
