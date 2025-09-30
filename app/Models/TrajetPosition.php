<?php

namespace App\Models;

// MongoDB
use MongoDB\Laravel\Eloquent\Model;
use MongoDB\Laravel\Relations\BelongsTo as MongoBelongsTo;
use MongoDB\Laravel\Eloquent\SoftDeletes;

// Carbon
use Carbon\Carbon;

/**
 * Class TrajetPosition
 * 
 * @package App\Models
 * 
 * @property string $_id
 * @property string $trajet_id
 * @property float $latitude
 * @property float $longitude
 * @property float|null $accuracy
 * @property float|null $speed
 * @property float|null $heading
 * @property float|null $altitude
 * @property float|null $altitude_accuracy
 * @property Carbon $recorded_at
 * @property Carbon $created_at
 * @property Carbon $updated_at
 * @property-read Trajet $trajet
 */
class TrajetPosition extends Model
{
    protected $connection = 'mongodb';
    
    protected $collection = 'trajet_positions';
    
    protected $fillable = [
        'trajet_id',
        'latitude',
        'longitude',
        'accuracy',
        'speed',
        'heading',
        'altitude',
        'altitude_accuracy',
        'recorded_at',
    ];

    protected $casts = [
        'latitude' => 'float',
        'longitude' => 'float',
        'accuracy' => 'float',
        'speed' => 'float',
        'heading' => 'float',
        'altitude' => 'float',
        'altitude_accuracy' => 'float',
        'recorded_at' => 'datetime',
    ];
    
    protected $dates = [
        'recorded_at',
        'created_at',
        'updated_at',
    ];
    
    protected $hidden = [
        '_id',
        'created_at',
        'updated_at',
    ];

    /**
     * Relation avec le modèle Trajet
     *
     * @return \MongoDB\Laravel\Relations\BelongsTo
     */
    public function trajet(): MongoBelongsTo
    {
        return $this->belongsTo(Trajet::class);
    }
    
    /**
     * Scope pour filtrer les positions par plage de dates
     *
     * @param \Illuminate\Database\Eloquent\Builder $query
     * @param string|\DateTime $startDate
     * @param string|\DateTime $endDate
     * @return \Illuminate\Database\Eloquent\Builder
     */
    public function scopeBetweenDates($query, $startDate, $endDate = null)
    {
        $start = $startDate instanceof \DateTime 
            ? $startDate 
            : Carbon::parse($startDate);
            
        $query->where('recorded_at', '>=', $start);
        
        if ($endDate) {
            $end = $endDate instanceof \DateTime 
                ? $endDate 
                : Carbon::parse($endDate)->endOfDay();
                
            $query->where('recorded_at', '<=', $end);
        }
        
        return $query;
    }
    
    /**
     * Scope pour les positions récentes
     *
     * @param \Illuminate\Database\Eloquent\Builder $query
     * @param int $minutes
     * @return \Illuminate\Database\Eloquent\Builder
     */
    public function scopeRecent($query, $minutes = 60)
    {
        return $query->where('recorded_at', '>=', now()->subMinutes($minutes));
    }
    
    /**
     * Convertir la position en tableau pour l'API
     *
     * @return array
     */
    public function toApiResponse()
    {
        return [
            'id' => (string) $this->_id,
            'trajet_id' => $this->trajet_id,
            'latitude' => $this->latitude,
            'longitude' => $this->longitude,
            'accuracy' => $this->accuracy,
            'speed' => $this->speed,
            'heading' => $this->heading,
            'altitude' => $this->altitude,
            'altitude_accuracy' => $this->altitude_accuracy,
            'recorded_at' => $this->recorded_at->toIso8601String(),
            'timestamp' => $this->recorded_at->getPreciseTimestamp(3),
        ];
    }
    
    /**
     * Créer une nouvelle instance de position à partir des données de géolocalisation
     *
     * @param array $positionData
     * @return static
     */
    public static function createFromPositionData(array $positionData)
    {
        return new static([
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
    }
    
    /**
     * Vérifier si la position est valide
     *
     * @return bool
     */
    public function isValid(): bool
    {
        return !empty($this->latitude) && !empty($this->longitude);
    }
    
    /**
     * Calculer la distance entre cette position et une autre position
     *
     * @param float $latitude
     * @param float $longitude
     * @param string $unit 'km' ou 'miles'
     * @return float
     */
    public function distanceTo($latitude, $longitude, $unit = 'km')
    {
        $theta = $this->longitude - $longitude;
        $dist = sin(deg2rad($this->latitude)) * sin(deg2rad($latitude)) + 
                cos(deg2rad($this->latitude)) * cos(deg2rad($latitude)) * cos(deg2rad($theta));
        
        $dist = acos($dist);
        $dist = rad2deg($dist);
        $miles = $dist * 60 * 1.1515;
        
        if ($unit === 'km') {
            return $miles * 1.609344;
        }
        
        return $miles;
    }
}
