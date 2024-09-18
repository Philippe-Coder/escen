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

	/**
	 * Sélectionne une liste de boxUser pour lesquels incrémenter le nombre de messages non lus
	 * @param string $boxUuid Le box dans lequel est envoyé le message
	 * @return void
	 */
	public static function incrementUnreadMessageCount(string $boxUuid): void
	{
		self::query()
			->where('box_uuid', $boxUuid)
			->whereNot('user_id', auth()->id()) // POur éviter d'incrémenter le compteur de l'expéditeur
			->get()
			->each(fn(self $boxUser) => $boxUser->setUnreadMessageCount());
	}


	/**
	 * Incrémente le nombre de messages non lus pour une instance de boxUser
	 * @return void
	 */
	private function setUnreadMessageCount(): void
	{
		$this->update(['unread_messages_count' => $this->unread_messages_count + 1]);
	}

	/**
	 * Réinitialise le nombre de messages non lus à 0
	 * @return void
	 */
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
}
