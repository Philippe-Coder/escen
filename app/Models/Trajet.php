<?php

namespace App\Models;

// Enums
use App\Enums\DemandeStatutEnum;
use App\Enums\TripStatutEnum;
use App\Enums\TypeTrajetEnum;

// Scopes
use App\Models\Scopes\UserChurchDataOnly;

// MongoDB
use MongoDB\Laravel\Eloquent\Model;
use MongoDB\Laravel\Relations\BelongsTo as MongoBelongsTo;
use MongoDB\Laravel\Relations\HasMany as MongoHasMany;
use MongoDB\Laravel\Relations\HasOne as MongoHasOne;
use MongoDB\Laravel\Relations\BelongsToMany as MongoBelongsToMany;

// Traits
use App\Traits\CountsRelationships;
use App\Traits\Routing\GenerateUniqueSlugTrait;

// Eloquent
use Illuminate\Database\Eloquent\Attributes\ScopedBy;
use Illuminate\Database\Eloquent\Collection;
use Illuminate\Database\Eloquent\SoftDeletes;


// Carbon
use Carbon\Carbon;

/**
 * @property User $initiator
 * @property Activity $activity
 * @property TypeTrajetEnum $type
 * @property Box $box
 * @property TripStatutEnum $status
 * @property Collection<array-key, Message> $messages
 * @property Collection<array-key, User> $participants
 * @property Collection<array-key, User> $users
	 * @property Collection<array-key, TrajetUser> $reservations
     * @property float|null $driver_latitude
     * @property float|null $driver_longitude
     * @property float|null $driver_heading
     * @property float|null $driver_speed
     * @property \Carbon\Carbon|null $driver_location_updated_at
     * @property \Illuminate\Database\Eloquent\Collection<\App\Models\TrajetPosition> $positions
     */
#[ScopedBy(UserChurchDataOnly::class)]
class Trajet extends Model
{
    use GenerateUniqueSlugTrait, SoftDeletes, CountsRelationships;
    
    protected $connection = 'mongodb';
    protected $collection = 'trajets';
    
    public $timestamps = false;
    protected $guarded = ['_id'];
    
    protected $primaryKey = '_id';
    
    /**
     * The "type" of the auto-incrementing ID.
     *
     * @var string
     */
    protected $keyType = 'string';
    
    /**
     * Indicates if the IDs are auto-incrementing.
     *
     * @var bool
     */
    public $incrementing = false;
    
    /**
     * Les attributs qui doivent être convertis.
     *
     * @var array<string, string>
     */
    protected $casts = [
        'places' => 'integer',
        'given_places' => 'integer',
        'departure_time' => 'datetime',
//      'departure_time' => ApiDateTimeCast::class,
        'created_at' => 'datetime',
        'updated_at' => 'datetime',
        'started_at' => 'datetime',
        'paused_at' => 'datetime',
        'resumed_at' => 'datetime',
        'ended_at' => 'datetime',
        'total_pause_duration' => 'integer', // en secondes
        'status' => TripStatutEnum::class,
        'type' => TypeTrajetEnum::class,
        'rated' => 'bool',
        'paused_by' => 'array',
        'paused_reason' => 'string',
        'paused_passengers' => 'array', // Liste des passagers concernés par la pause
        'driver_latitude' => 'float',
        'driver_longitude' => 'float',
        'driver_heading' => 'float',
        'driver_speed' => 'float',
        'driver_location_updated_at' => 'datetime'
    ];

	protected $with = [
		'location'
	];

	protected $attributes = [
		'status' => TripStatutEnum::PENDING,
		'rated' => false
	];

    /**
     * Relation avec l'activité associée au trajet
     *
     * @return \MongoDB\Laravel\Relations\BelongsTo
     */
    public function activity(): MongoBelongsTo
    {
        return $this->belongsTo(Activity::class);
    }

    /**
     * Relation avec les utilisateurs participants au trajet
     *
     * @return \MongoDB\Laravel\Relations\BelongsToMany
     */
    public function users(): MongoBelongsToMany
    {
        return $this->belongsToMany(User::class, null, 'trajet_ids', 'user_ids');
    }

    /**
     * Relation avec le véhicule utilisé pour le trajet
     *
     * @return \MongoDB\Laravel\Relations\BelongsTo
     */
    public function vehicle(): MongoBelongsTo
    {
        return $this->belongsTo(Vehicle::class);
    }

    /**
     * Relation avec l'initiateur du trajet
     *
     * @return \MongoDB\Laravel\Relations\BelongsTo
     */
    public function initiator(): MongoBelongsTo
    {
        return $this->belongsTo(User::class, 'user_id');
    }

    /**
     * Relation avec les messages du trajet
     *
     * @return \MongoDB\Laravel\Relations\HasMany
     */
    public function messages(): MongoHasMany
    {
        return $this->hasMany(Message::class);
    }

    /**
     * Relation avec les participants acceptés au trajet
     *
     * @return \MongoDB\Laravel\Relations\HasMany
     */
    public function participants(): MongoHasMany
    {
        return $this->reservations()->where('status', DemandeStatutEnum::ACCEPTED->value);
    }

    /**
     * Relation avec les réservations du trajet
     *
     * @return \MongoDB\Laravel\Relations\HasMany
     */
    public function reservations(): MongoHasMany
    {
        return $this->hasMany(TrajetUser::class);
    }

    /**
     * Relation avec les utilisateurs du trajet (alias de reservations)
     *
     * @return \MongoDB\Laravel\Relations\HasMany
     */
    public function trajetUsers(): MongoHasMany
    {
		return $this->hasMany(TrajetUser::class);
	}

    /**
     * Relation avec les positions GPS du trajet
     * 
     * @return \MongoDB\Laravel\Relations\HasMany
     */
    public function positions(): MongoHasMany
    {
        return $this->hasMany(TrajetPosition::class);
    }
    
    /**
     * Obtenir la dernière position enregistrée pour ce trajet.
     * 
     * @return \MongoDB\Laravel\Relations\HasOne
     */
    public function latestPosition(): MongoHasOne
    {
        return $this->hasOne(TrajetPosition::class)->latest('recorded_at');
    }
    
    /**
     * Mettre à jour la position du conducteur
     * 
     * @param array $positionData
     * @return \App\Models\TrajetPosition
     */
    public function updateDriverPosition(array $positionData): TrajetPosition
    {
        // Créer une nouvelle position
        $position = $this->positions()->create([
            'trajet_id' => $this->_id,
            'latitude' => $positionData['latitude'],
            'longitude' => $positionData['longitude'],
            'accuracy' => $positionData['accuracy'] ?? null,
            'speed' => $positionData['speed'] ?? null,
            'heading' => $positionData['heading'] ?? null,
            'altitude' => $positionData['altitude'] ?? null,
            'altitude_accuracy' => $positionData['altitude_accuracy'] ?? null,
            'recorded_at' => isset($positionData['timestamp']) 
                ? Carbon::createFromTimestampMs($positionData['timestamp'])
                : now(),
        ]);
        
        // Mettre à jour les champs de position sur le trajet
        $this->update([
            'driver_latitude' => $position->latitude,
            'driver_longitude' => $position->longitude,
            'driver_heading' => $position->heading,
            'driver_speed' => $position->speed,
            'driver_location_updated_at' => $position->recorded_at,
        ]);
        
        return $position;
    }

    /**
     * Relation avec l'emplacement de départ/arrivée du trajet
     * 
     * @return \MongoDB\Laravel\Relations\BelongsTo
     */
    public function location(): MongoBelongsTo
    {
        return $this->belongsTo(Location::class);
    }

    /**
     * Relation avec la boîte de discussion du trajet
     * 
     * @return \MongoDB\Laravel\Relations\HasOne
     */
    public function box(): MongoHasOne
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
