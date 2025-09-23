<?php

namespace App\Services;

use App\Models\Trajet;
use App\Models\TrajetPosition;
use App\Notifications\TrajetPositionUpdatedNotification;
use Carbon\Carbon;
use Illuminate\Support\Facades\Log;

class TrajetTrackingService
{
    protected $trajet;
    protected $lastPosition;
    protected $lastStopTime;
    protected $unexpectedStopThreshold = 300; // 5 minutes en secondes
    protected $updateInterval = 30; // Intervalle de mise à jour en secondes
    protected $batterySaveMode = false; // Mode économie de batterie

    public function __construct(Trajet $trajet)
    {
        $this->trajet = $trajet;
        $this->lastPosition = $trajet->positions()->latest('timestamp')->first();
        
        // Vérifier si le mode économie de batterie est activé
        $this->batterySaveMode = $this->shouldEnableBatterySaver();
        
        // Ajuster l'intervalle de mise à jour en fonction du mode
        if ($this->batterySaveMode) {
            $this->updateInterval = 60; // Mises à jour moins fréquentes en mode économie
        }
    }
    
    /**
     * Détermine si le mode économie de batterie doit être activé
     */
    protected function shouldEnableBatterySaver(): bool
    {
        // Vérifier si la batterie est faible (moins de 20%)
        if (request()->has('battery_level') && request('battery_level') < 20) {
            return true;
        }
        
        // Vérifier si l'appareil est en mode économie d'énergie
        if (request()->has('power_save_mode') && request('power_save_mode') === 'true') {
            return true;
        }
        
        return false;
    }
    
    /**
     * Récupère l'intervalle de mise à jour actuel
     */
    public function getUpdateInterval(): int
    {
        return $this->updateInterval;
    }

    /**
     * Traite une nouvelle position et déclenche les notifications nécessaires
     */
    public function processNewPosition(array $positionData): TrajetPosition
    {
        // Créer et enregistrer la nouvelle position
        $position = $this->createPosition($positionData);
        
        // Vérifier les arrêts non prévus
        $this->checkForUnexpectedStop($position);
        
        // Calculer l'ETA si nécessaire
        $eta = $this->calculateEta($position);
        
        // Mettre à jour l'état du trajet si nécessaire
        $this->updateTrajetStatus($position);
        
        // Notifier les passagers
        if ($this->shouldNotifyPassengers($position)) {
            $this->notifyPassengers($position, $eta);
        }
        
        return $position;
    }

    /**
     * Crée une nouvelle position de trajet
     */
    protected function createPosition(array $data): TrajetPosition
    {
        $position = new TrajetPosition([
            'trajet_id' => $this->trajet->id,
            'latitude' => $data['latitude'],
            'longitude' => $data['longitude'],
            'accuracy' => $data['accuracy'] ?? null,
            'speed' => $data['speed'] ?? null,
            'heading' => $data['heading'] ?? null,
            'altitude' => $data['altitude'] ?? null,
            'timestamp' => $data['timestamp'] ?? now(),
        ]);

        $position->save();
        $this->lastPosition = $position;
        
        return $position;
    }

    /**
     * Vérifie les arrêts non prévus
     */
    protected function checkForUnexpectedStop(TrajetPosition $position): void
    {
        // Si la vitesse est très faible ou nulle
        if ($position->speed < 1) {
            if ($this->lastStopTime === null) {
                $this->lastStopTime = now();
            } else {
                $stopDuration = now()->diffInSeconds($this->lastStopTime);
                
                // Si l'arrêt dure plus que le seuil défini
                if ($stopDuration >= $this->unexpectedStopThreshold) {
                    $this->handleUnexpectedStop($position, $stopDuration);
                }
            }
        } else {
            $this->lastStopTime = null;
        }
    }

    /**
     * Gère un arrêt non prévu
     */
    protected function handleUnexpectedStop(TrajetPosition $position, int $duration): void
    {
        // Envoyer une notification au conducteur
        $driver = $this->trajet->initiator;
        $driver->notify(new \App\Notifications\UnexpectedStopNotification(
            $this->trajet,
            $position,
            $duration
        ));
        
        // Enregistrer l'événement dans les logs
        Log::warning("Arrêt non prévu détecté", [
            'trajet_id' => $this->trajet->id,
            'position_id' => $position->id,
            'duration_seconds' => $duration,
            'location' => [
                'latitude' => $position->latitude,
                'longitude' => $position->longitude,
            ]
        ]);
    }

    /**
     * Calcule le temps d'arrivée estimé (ETA)
     */
    protected function calculateEta(TrajetPosition $position): ?int
    {
        // Récupérer la destination du trajet
        $destination = $this->trajet->location;
        
        if (!$destination) {
            return null;
        }
        
        // Calculer la distance restante (en mètres)
        $distance = $this->calculateDistance(
            $position->latitude,
            $position->longitude,
            $destination->getLatitude(),
            $destination->getLongitude()
        );
        
        // Si la distance est très faible, on est arrivé
        if ($distance < 50) { // Moins de 50m
            return 0;
        }
        
        // Calculer la vitesse moyenne (en m/s)
        $averageSpeed = $this->calculateAverageSpeed();
        
        // Si la vitesse est trop faible, utiliser une vitesse par défaut (30 km/h)
        $averageSpeed = max($averageSpeed, 8.33); // 8.33 m/s = 30 km/h
        
        // Calculer l'ETA en minutes
        $etaSeconds = $distance / $averageSpeed;
        return (int) ceil($etaSeconds / 60);
    }
    
    /**
     * Calcule la vitesse moyenne basée sur les dernières positions
     */
    protected function calculateAverageSpeed(): float
    {
        // Récupérer les 10 dernières positions (environ 5 minutes de données)
        $positions = $this->trajet->positions()
            ->orderBy('timestamp', 'desc')
            ->take(10)
            ->get();
            
        if ($positions->count() < 2) {
            return 0;
        }
        
        $totalDistance = 0;
        $totalTime = 0;
        
        for ($i = 1; $i < $positions->count(); $i++) {
            $prev = $positions[$i];
            $current = $positions[$i - 1];
            
            $distance = $this->calculateDistance(
                $prev->latitude,
                $prev->longitude,
                $current->latitude,
                $current->longitude
            );
            
            $time = $current->timestamp->diffInSeconds($prev->timestamp);
            
            if ($time > 0) {
                $totalDistance += $distance;
                $totalTime += $time;
            }
        }
        
        return $totalTime > 0 ? ($totalDistance / $totalTime) : 0;
    }
    
    /**
     * Calcule la distance entre deux points en mètres (formule de Haversine)
     */
    protected function calculateDistance($lat1, $lon1, $lat2, $lon2): float
    {
        $earthRadius = 6371000; // Rayon de la Terre en mètres
        
        $dLat = deg2rad($lat2 - $lat1);
        $dLon = deg2rad($lon2 - $lon1);
        
        $a = sin($dLat / 2) * sin($dLat / 2) +
             cos(deg2rad($lat1)) * cos(deg2rad($lat2)) *
             sin($dLon / 2) * sin($dLon / 2);
             
        $c = 2 * atan2(sqrt($a), sqrt(1 - $a));
        
        return $earthRadius * $c;
    }
    
    /**
     * Notifie les passagers de la position actuelle
     */
    /**
     * Détermine si les passagers doivent être notifiés
     */
    protected function shouldNotifyPassengers(TrajetPosition $position): bool
    {
        // Ne pas notifier si la position n'a pas changé de manière significative
        if ($this->lastPosition && $this->calculateDistance(
            $this->lastPosition->latitude,
            $this->lastPosition->longitude,
            $position->latitude,
            $position->longitude
        ) < 10) { // Moins de 10 mètres de déplacement
            return false;
        }
        
        return true;
    }
    
    /**
     * Met à jour l'état du trajet en fonction de la position actuelle
     */
    protected function updateTrajetStatus(TrajetPosition $position): void
    {
        // Mettre à jour la dernière position connue du trajet
        $this->trajet->update([
            'last_known_latitude' => $position->latitude,
            'last_known_longitude' => $position->longitude,
            'last_position_update' => now(),
            'current_speed' => $position->speed,
            'heading' => $position->heading
        ]);
        
        // Vérifier si le trajet est proche de la destination
        $this->checkProximityToDestination($position);
    }
    
    /**
     * Vérifie si le trajet est proche de la destination
     */
    protected function checkProximityToDestination(TrajetPosition $position): void
    {
        $destination = $this->trajet->location;
        
        if (!$destination) {
            return;
        }
        
        $distanceToDestination = $this->calculateDistance(
            $position->latitude,
            $position->longitude,
            $destination->getLatitude(),
            $destination->getLongitude()
        );
        
        // Si la distance est inférieure à 500 mètres, déclencher une notification d'approche
        if ($distanceToDestination < 500 && !$this->trajet->is_near_destination) {
            $this->trajet->update(['is_near_destination' => true]);
            
            // Notifier les passagers de l'approche de la destination
            $this->notifyPassengers($position, 0, 'arrival_soon');
        }
    }
    
    /**
     * Notifie les passagers d'une mise à jour de position
     */
    protected function notifyPassengers(TrajetPosition $position, ?int $eta, string $type = 'position_update'): void
    {
        $passengers = $this->trajet->participants;
        
        foreach ($passengers as $passenger) {
            // Ne pas notifier si la dernière notification est trop récente
            $lastNotification = $passenger->notifications()
                ->where('type', TrajetPositionUpdatedNotification::class)
                ->where('created_at', '>', now()->subSeconds($this->updateInterval))
                ->first();
                
            if ($lastNotification && $type === 'position_update') {
                continue;
            }
            
            $passenger->notify(new TrajetPositionUpdatedNotification(
                $this->trajet,
                $position,
                $eta,
                $type
            ));
        }
    }
}
