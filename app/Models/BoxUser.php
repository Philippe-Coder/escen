<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Relations\BelongsTo;
use MongoDB\Laravel\Eloquent\Model;

/**
 * @property int $unread_messages_count
 * @property Box $box
 */
class BoxUser extends Model
{
	public $timestamps = false;

	protected $keyType = "string";

	protected $guarded = false;

	protected $casts = [
		'unread_messages_count' => 'integer'
	];

	protected $attributes = [
		'unread_messages_count' => 0
	];

	/**
	 * Sélectionne une liste de boxUser pour lesquels incrémenter le nombre de messages non lus
	 * @param string $boxId
	 * @return void
	 */
	public static function incrementUnreadMessageCount(string $boxId): void
	{
		self::query()
			->where('box_id', $boxId)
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
		$this->update(['unread_messages_count' => $this->increment("unread_messages_count")]);
	}

	/**
	 * Réinitialise le nombre de messages non lus
	 * @return void
	 */
	public function setUnreadMessagesCountToZero(): void
	{
		$this->update(['unread_messages_count' => 0]);
	}

	public function box(): BelongsTo
	{
		return $this->belongsTo(Box::class, 'box_id');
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
