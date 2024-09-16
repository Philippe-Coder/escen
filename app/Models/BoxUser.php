<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Concerns\HasUuids;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasManyThrough;
use Illuminate\Database\Eloquent\Relations\Pivot;

/**
 * @property int $unread_messages_count
 * @property Box $box
 */
class BoxUser extends Pivot
{
	use HasUuids;

	public $timestamps = false;

	protected $keyType = "string";

	protected $primaryKey = "uuid";

	protected $guarded = false;

	protected $casts = [
		'unread_messages_count' => 'integer'
	];

	public static function setUnreadMessageCountForList(string $boxUuid): void
	{
		self::query()->where('box_uuid', $boxUuid)->get()->each(fn(self $boxUser) => $boxUser->setUnreadMessageCount());
	}

	private function setUnreadMessageCount(): void
	{
		$this->update(['unread_messages_count' => $this->unread_messages_count + 1]);
	}

	public function setUnreadMessagesCountToZero(): void
	{
		$this->update(['unread_messages_count' => 0]);
	}

	public function box(): BelongsTo
	{
		return $this->belongsTo(Box::class, 'box_uuid');
	}

	public function user(): BelongsTo
	{
		return $this->belongsTo(User::class);
	}

	public function reservation(): BelongsTo
	{
		return $this->belongsTo(TrajetUser::class, 'trajet_user_id');
	}

	public function activity(): BelongsTo
	{
		return $this->belongsTo(Activity::class);
	}

	public function messages(): HasManyThrough
	{
		return $this->hasManyThrough(Message::class, Box::class, 'uuid', 'box_uuid', 'box_uuid', 'uuid');
	}
}
