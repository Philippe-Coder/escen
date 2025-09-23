<?php

namespace App\Models;

use App\Enums\DemandeStatutEnum;
use App\Enums\TripStatutEnum;
use App\Enums\TypeTrajetEnum;
use App\Models\Scopes\UserChurchDataOnly;
use App\Traits\CountsRelationships;
use App\Traits\Routing\GenerateUniqueSlugTrait;
use Illuminate\Database\Eloquent\Attributes\ScopedBy;
use Illuminate\Database\Eloquent\{Collection, SoftDeletes};
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\HasManyThrough;
use Illuminate\Database\Eloquent\Relations\HasOne;
use MongoDB\Laravel\Eloquent\Model;
use Carbon\Carbon;

/**
 * @property User $initiator
 * @property Activity $activity
 * @property TypeTrajetEnum $type
 * @property Location $location
 * @property Box $box
 * @property TripStatutEnum $status
 * @property Collection<array-key, Message> $messages
 * @property Collection<array-key, User> $participants
 * @property Collection<array-key, User> $users
 * @property Collection<array-key, TrajetUser> $reservations
 */
#[ScopedBy(UserChurchDataOnly::class)]
class Trajet extends Model
{
	use GenerateUniqueSlugTrait, SoftDeletes, CountsRelationships;

	public $timestamps = false;
	protected $guarded = ['id'];
	protected $casts = [
		'places' => 'integer',
		'given_places' => 'integer',
		'departure_time' => 'datetime',
//		'departure_time' => ApiDateTimeCast::class,
		'type' => TypeTrajetEnum::class,
		'created_at' => 'datetime',
		'updated_at' => 'datetime',
		'started_at' => 'datetime',
		'paused_at' => 'datetime',
		'resumed_at' => 'datetime',
		'ended_at' => 'datetime',
		'total_pause_duration' => 'integer', // en secondes
		'status' => TripStatutEnum::class,
		'rated' => 'bool',
		'paused_by' => 'array',
		'paused_reason' => 'string',
		'paused_passengers' => 'array' // Liste des passagers concernés par la pause
	];

	protected $with = [
		'location'
	];

	protected $attributes = [
		'status' => TripStatutEnum::PENDING,
		'rated' => false
	];

	public function activity(): BelongsTo
	{
		return $this->belongsTo(Activity::class);
	}

	public function users(): BelongsToMany
	{
		return $this->belongsToMany(User::class)->using(TrajetUser::class);
	}

	public function vehicle(): BelongsTo
	{
		return $this->belongsTo(Vehicle::class);
	}

	public function initiator(): BelongsTo
	{
		return $this->belongsTo(User::class, 'user_id');
	}

	public function messages(): HasManyThrough
	{
		return $this->hasManyThrough(Message::class, Box::class);
	}

	public function participants(): HasMany
	{
		return $this->reservations()->where('status', DemandeStatutEnum::ACCEPTED);
	}

	public function reservations(): HasMany
	{
		return $this->trajetUsers();
	}

	public function trajetUsers(): HasMany
	{
		return $this->hasMany(TrajetUser::class);
	}

    /**
     * Relation avec les positions GPS du trajet
     */
    public function positions(): HasMany
    {
        return $this->hasMany(TrajetPosition::class);
    }

	public function location(): BelongsTo
	{
		return $this->belongsTo(Location::class);
	}

	public function box(): HasOne
	{
		return $this->hasOne(Box::class);
	}

	/**
	 * Démarrer le trajet
	 */
	public function demarrer(): void
	{
		if ($this->status !== TripStatutEnum::PENDING) {
			throw new \Exception('Le trajet ne peut pas être démarré dans son état actuel');
		}

		$this->update([
			'status' => TripStatutEnum::IN_PROGRESS,
			'started_at' => now(),
			'paused_at' => null,
			'resumed_at' => null,
			'ended_at' => null,
			'total_pause_duration' => 0
		]);
	}

	/**
	 * Mettre le trajet en pause
	 */
	public function mettreEnPause(string $raison, ?array $passagersIds = null): void
	{
		if ($this->status !== TripStatutEnum::IN_PROGRESS) {
			throw new \Exception('Le trajet doit être en cours pour être mis en pause');
		}

		$this->update([
			'status' => TripStatutEnum::PAUSED,
			'paused_at' => now(),
			'paused_reason' => $raison,
			'paused_passengers' => $passagersIds,
			'paused_by' => [
				'user_id' => auth()->id(),
				'user_name' => auth()->user()->name,
				'at' => now()
			]
		]);
	}

    /**
     * Reprendre le trajet après une pause (manuel ou automatique)
     * @param Carbon|string|null $resumedAt
     * @param int|null $pauseDuration
     */
    public function reprendre($resumedAt = null, ?int $pauseDuration = null): void
    {
        if ($this->status !== TripStatutEnum::PAUSED) {
            throw new \Exception('Le trajet doit être en pause pour être repris');
        }

        $resumedAt = $resumedAt ? (is_string($resumedAt) ? Carbon::parse($resumedAt) : $resumedAt) : now();
        $pausedAt = $this->paused_at ?? $resumedAt;
        $pauseDuration = $pauseDuration ?? $resumedAt->diffInSeconds($pausedAt);

        $this->update([
            'status' => TripStatutEnum::IN_PROGRESS,
            'resumed_at' => $resumedAt,
            'total_pause_duration' => ($this->total_pause_duration ?? 0) + $pauseDuration,
            'paused_reason' => null,
            'paused_passengers' => null,
            'paused_by' => null,
            'paused_at' => null
        ]);
    }

	/**
	 * Terminer le trajet
	 */
	public function terminer(): void
	{
		if (!in_array($this->status, [TripStatutEnum::IN_PROGRESS, TripStatutEnum::PAUSED])) {
			throw new \Exception('Le trajet doit être en cours ou en pause pour être terminé');
		}

		$this->update([
			'status' => TripStatutEnum::ENDED,
			'ended_at' => now()
		]);
	}

	/**
	 * Vérifie si le trajet est en cours
	 */
	public function estEnCours(): bool
	{
		return $this->status === TripStatutEnum::IN_PROGRESS;
	}

	/**
	 * Vérifie si le trajet est en pause
	 */
	public function estEnPause(): bool
	{
		return $this->status === TripStatutEnum::PAUSED;
	}

	/**
	 * Vérifie si le trajet est terminé
	 */
	public function estTermine(): bool
	{
		return $this->status === TripStatutEnum::ENDED;
	}

	/**
	 * Récupère la durée totale du trajet (en secondes)
	 */
	public function dureeTotale(): int
	{
		if (!$this->started_at) {
			return 0;
		}

		$endTime = $this->ended_at ?? now();
		$dureeTotale = $endTime->diffInSeconds($this->started_at);
		
		// Soustrayez le temps de pause total
		return $dureeTotale - ($this->total_pause_duration ?? 0);
	}
}
