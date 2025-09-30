<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Trajet;
use App\Models\TrajetPosition;
use Illuminate\Http\Request;
use MongoDB\Laravel\Database\MongoDB;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Validator;
use Carbon\Carbon;

class TrajetPositionController extends Controller
{
    /**
     * Enregistrer une nouvelle position pour un trajet.
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  \App\Models\Trajet  $trajet
     * @return \Illuminate\Http\JsonResponse
     */
    public function store(Request $request, Trajet $trajet)
    {
        // Valider les données de la requête
        $validator = Validator::make($request->all(), [
            'latitude' => 'required|numeric|between:-90,90',
            'longitude' => 'required|numeric|between:-180,180',
            'speed' => 'nullable|numeric|min:0',
            'heading' => 'nullable|numeric|between:0,360',
            'accuracy' => 'nullable|numeric|min:0',
            'altitude' => 'nullable|numeric',
            'altitude_accuracy' => 'nullable|numeric|min:0',
            'timestamp' => 'nullable|integer',
        ]);

        if ($validator->fails()) {
            return response()->json([
                'success' => false,
                'message' => 'Validation error',
                'errors' => $validator->errors(),
            ], 422);
        }

        // Initialiser la session MongoDB
        $mongoClient = MongoDB::getMongoClient();
        if (!$mongoClient) {
            return response()->json([
                'success' => false,
                'message' => 'Impossible de se connecter à la base de données',
            ], 500);
        }

        $session = null;
        
        try {
            // Démarrer une session MongoDB pour la transaction
            $session = $mongoClient->startSession();
            if (!$session) {
                throw new \Exception('Impossible de démarrer une session MongoDB');
            }
            
            // Démarrer la transaction
            $session->startTransaction();
            
            try {
                // Préparer les données de la position
                $positionData = [
                    'trajet_id' => $trajet->_id,
                    'latitude' => (float) $request->latitude,
                    'longitude' => (float) $request->longitude,
                ];
                
                // Ajouter les champs optionnels s'ils sont présents
                $optionalFields = [
                    'speed', 'heading', 'accuracy', 'altitude', 'altitude_accuracy'
                ];
                
                foreach ($optionalFields as $field) {
                    if ($request->has($field) && !is_null($request->$field)) {
                        $positionData[$field] = (float) $request->$field;
                    }
                }
                
                // Définir la date d'enregistrement
                $positionData['recorded_at'] = $request->has('timestamp')
                    ? Carbon::createFromTimestampMs($request->timestamp)
                    : now();
                
                // Créer et sauvegarder la nouvelle position
                $position = new TrajetPosition($positionData);
                $position->save();

                // Mettre à jour la position actuelle du trajet
                $trajet->update([
                    'driver_latitude' => $request->latitude,
                    'driver_longitude' => $request->longitude,
                    'driver_heading' => $request->heading ?? null,
                    'driver_speed' => $request->speed ?? null,
                    'driver_location_updated_at' => now(),
                ]);

                // Valider la transaction
                $session->commitTransaction();

                // Préparer les données de réponse
                $responseData = $position->toArray();
                if (isset($responseData['recorded_at']) && $responseData['recorded_at'] instanceof \MongoDB\BSON\UTCDateTime) {
                    $responseData['recorded_at'] = $responseData['recorded_at']->toDateTime()->format('c');
                }

                return response()->json([
                    'success' => true,
                    'message' => 'Position enregistrée avec succès',
                    'data' => [
                        'position' => $responseData,
                        'trajet' => [
                            'id' => (string) $trajet->_id,
                            'status' => $trajet->status->value,
                        ],
                    ],
                ]);
            } catch (\Exception $e) {
                // Annuler la transaction en cas d'erreur
                if ($session->inTransaction()) {
                    $session->abortTransaction();
                }
                \Log::error('Erreur lors de l\'enregistrement de la position: ' . $e->getMessage());
                return response()->json([
                    'success' => false,
                    'message' => 'Erreur lors de l\'enregistrement de la position',
                    'error' => config('app.debug') ? $e->getMessage() : null,
                ], 500);
            } finally {
                // Toujours fermer la session
                if ($session) {
                    $session->endSession();
                }
            }
        } catch (\Exception $e) {
            \Log::error('Erreur lors de l\'initialisation de la transaction: ' . $e->getMessage());
            return response()->json([
                'success' => false,
                'message' => 'Erreur lors de l\'initialisation de la transaction',
                'error' => config('app.debug') ? $e->getMessage() : null,
            ], 500);
        }
    }

    // ... autres méthodes du contrôleur ...
}


namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Trajet;
use App\Models\TrajetPosition;
use Illuminate\Http\Request;
use MongoDB\Laravel\Database\MongoDB;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Validator;
use Carbon\Carbon;

class TrajetPositionController extends Controller
{
    /**
     * Enregistrer une nouvelle position pour un trajet.
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  \App\Models\Trajet  $trajet
     * @return \Illuminate\Http\JsonResponse
     */
    public function store(Request $request, Trajet $trajet)
    {
        // Valider les données de la requête
        $validator = Validator::make($request->all(), [
            'latitude' => 'required|numeric|between:-90,90',
            'longitude' => 'required|numeric|between:-180,180',
            'speed' => 'nullable|numeric|min:0',
            'heading' => 'nullable|numeric|between:0,360',
            'accuracy' => 'nullable|numeric|min:0',
            'altitude' => 'nullable|numeric',
            'altitude_accuracy' => 'nullable|numeric|min:0',
            'timestamp' => 'nullable|integer',
        ]);

        if ($validator->fails()) {
            return response()->json([
                'success' => false,
                'message' => 'Validation error',
                'errors' => $validator->errors(),
            ], 422);
        }

        // Initialiser la session MongoDB
        $mongoClient = MongoDB::getMongoClient();
        if (!$mongoClient) {
            return response()->json([
                'success' => false,
                'message' => 'Impossible de se connecter à la base de données',
            ], 500);
        }

        $session = null;
        
        try {
            // Démarrer une session MongoDB pour la transaction
            $session = $mongoClient->startSession();
            if (!$session) {
                throw new \Exception('Impossible de démarrer une session MongoDB');
            }
            
            // Démarrer la transaction
            $session->startTransaction();
            
            try {
                // Préparer les données de la position
                $positionData = [
                    'trajet_id' => $trajet->_id,
                    'latitude' => (float) $request->latitude,
                    'longitude' => (float) $request->longitude,
                ];
                
                // Ajouter les champs optionnels s'ils sont présents
                $optionalFields = [
                    'speed', 'heading', 'accuracy', 'altitude', 'altitude_accuracy'
                ];
                
                foreach ($optionalFields as $field) {
                    if ($request->has($field) && !is_null($request->$field)) {
                        $positionData[$field] = (float) $request->$field;
                    }
                }
                
                // Définir la date d'enregistrement
                $positionData['recorded_at'] = $request->has('timestamp')
                    ? Carbon::createFromTimestampMs($request->timestamp)
                    : now();
                
                // Créer et sauvegarder la nouvelle position
                $position = new TrajetPosition($positionData);
                $position->save();

                // Mettre à jour la position actuelle du trajet
                $trajet->update([
                    'driver_latitude' => $request->latitude,
                    'driver_longitude' => $request->longitude,
                    'driver_heading' => $request->heading ?? null,
                    'driver_speed' => $request->speed ?? null,
                    'driver_location_updated_at' => now(),
                ]);

                // Valider la transaction
                $session->commitTransaction();

                // Préparer les données de réponse
                $responseData = $position->toArray();
                if (isset($responseData['recorded_at']) && $responseData['recorded_at'] instanceof \MongoDB\BSON\UTCDateTime) {
                    $responseData['recorded_at'] = $responseData['recorded_at']->toDateTime()->format('c');
                }

                return response()->json([
                    'success' => true,
                    'message' => 'Position enregistrée avec succès',
                    'data' => [
                        'position' => $responseData,
                        'trajet' => [
                            'id' => (string) $trajet->_id,
                            'status' => $trajet->status->value,
                        ],
                    ],
                ]);
            } catch (\Exception $e) {
                // Annuler la transaction en cas d'erreur
                if ($session->inTransaction()) {
                    $session->abortTransaction();
                }
                
                \Log::error('Erreur lors de l\'enregistrement de la position: ' . $e->getMessage());
                
                return response()->json([
                    'success' => false,
                    'message' => 'Erreur lors de l\'enregistrement de la position',
                    'error' => config('app.debug') ? $e->getMessage() : null,
                ], 500);
            } finally {
                // Toujours fermer la session
                if ($session) {
                    $session->endSession();
                }
            }
        } catch (\Exception $e) {
            \Log::error('Erreur lors de l\'initialisation de la transaction: ' . $e->getMessage());
            
            return response()->json([
                'success' => false,
                'message' => 'Erreur lors de l\'initialisation de la transaction',
                'error' => config('app.debug') ? $e->getMessage() : null,
            ], 500);
        }
    }

    /**
     * Récupérer l'historique des positions pour un trajet.
     *
{{ ... }}
     * @param  \App\Models\Trajet  $trajet
     * @return \Illuminate\Http\JsonResponse
     */
    public function index(Request $request, Trajet $trajet)
    {
        $validator = Validator::make($request->all(), [
            'start_date' => 'nullable|date',
            'end_date' => 'nullable|date|after_or_equal:start_date',
            'limit' => 'nullable|integer|min:1|max:1000',
        ]);

        if ($validator->fails()) {
            return response()->json([
                'success' => false,
                'message' => 'Validation error',
                'errors' => $validator->errors(),
            ], 422);
        }

        $mongoClient = MongoDB::getMongoClient();
        if (!$mongoClient) {
            return response()->json([
                'success' => false,
                'message' => 'Impossible de se connecter à la base de données',
            ], 500);
        }

        $session = null;
        
        try {
            // Démarrer une session MongoDB
            $session = $mongoClient->startSession();
            if (!$session) {
                throw new \Exception('Impossible de démarrer une session MongoDB');
            }
            
            try {
                $query = $trajet->positions()->orderBy('recorded_at', 'asc');

                // Filtrer par date de début
                if ($request->has('start_date')) {
                    $startDate = Carbon::parse($request->start_date);
                    $query->where('recorded_at', '>=', $startDate);
                }

                // Filtrer par date de fin
                if ($request->has('end_date')) {
                    $endDate = Carbon::parse($request->end_date)->endOfDay();
                    $query->where('recorded_at', '<=', $endDate);
                }

                // Limiter le nombre de résultats
                $limit = $request->input('limit', 1000);
                $positions = $query->take($limit)->get();

                // Formater les données de réponse
                $formattedPositions = $positions->map(function ($position) {
                    $positionData = [
                        'id' => (string) $position->_id,
                        'trajet_id' => (string) $position->trajet_id,
                        'latitude' => (float) $position->latitude,
                        'longitude' => (float) $position->longitude,
                        'speed' => isset($position->speed) ? (float) $position->speed : null,
                        'heading' => isset($position->heading) ? (float) $position->heading : null,
                        'accuracy' => isset($position->accuracy) ? (float) $position->accuracy : null,
                        'altitude' => isset($position->altitude) ? (float) $position->altitude : null,
                        'altitude_accuracy' => isset($position->altitude_accuracy) ? (float) $position->altitude_accuracy : null,
                    ];

                    // Gérer la date en fonction de son type
                    if (isset($position->recorded_at)) {
                        if ($position->recorded_at instanceof \MongoDB\BSON\UTCDateTime) {
                            $recordedAt = $position->recorded_at->toDateTime();
                            $positionData['recorded_at'] = $recordedAt->format('c');
                            $positionData['timestamp'] = (int) ($recordedAt->getTimestamp() * 1000);
                        } elseif ($position->recorded_at instanceof \Carbon\Carbon) {
                            $positionData['recorded_at'] = $position->recorded_at->toIso8601String();
                            $positionData['timestamp'] = $position->recorded_at->getPreciseTimestamp(3);
                        }
                    }

                    return $positionData;
                });

                // Préparer les métadonnées de réponse
                $responseData = [
                    'trajet_id' => (string) $trajet->_id,
                    'positions' => $formattedPositions,
                    'count' => $formattedPositions->count(),
                ];

                // Ajouter les dates de début et de fin si des positions existent
                if ($positions->isNotEmpty()) {
                    $firstPosition = $positions->first();
                    $lastPosition = $positions->last();
                    
                    if (isset($firstPosition->recorded_at)) {
                        if ($firstPosition->recorded_at instanceof \MongoDB\BSON\UTCDateTime) {
                            $responseData['first_recorded_at'] = $firstPosition->recorded_at->toDateTime()->format('c');
                        } elseif ($firstPosition->recorded_at instanceof \Carbon\Carbon) {
                            $responseData['first_recorded_at'] = $firstPosition->recorded_at->toIso8601String();
                        }
                    }
                    
                    if (isset($lastPosition->recorded_at)) {
                        if ($lastPosition->recorded_at instanceof \MongoDB\BSON\UTCDateTime) {
                            $responseData['last_recorded_at'] = $lastPosition->recorded_at->toDateTime()->format('c');
                        } elseif ($lastPosition->recorded_at instanceof \Carbon\Carbon) {
                            $responseData['last_recorded_at'] = $lastPosition->recorded_at->toIso8601String();
                        }
                    }
                } else {
                    $responseData['first_recorded_at'] = null;
                    $responseData['last_recorded_at'] = null;
                }

                return response()->json([
                    'success' => true,
                    'data' => $responseData,
                ]);
            } catch (\Exception $e) {
                Log::error('Erreur lors de la récupération de l\'historique des positions: ' . $e->getMessage());
                
                return response()->json([
                    'success' => false,
                    'message' => 'Une erreur est survenue lors de la récupération de l\'historique des positions',
                    'error' => config('app.debug') ? $e->getMessage() : null,
                ], 500);
            } finally {
                // Toujours fermer la session
                if ($session) {
                    $session->endSession();
                }
            }
        } catch (\Exception $e) {
            Log::error('Erreur lors de l\'initialisation de la session MongoDB: ' . $e->getMessage());
            
            return response()->json([
                'success' => false,
                'message' => 'Erreur de connexion à la base de données',
                'error' => config('app.debug') ? $e->getMessage() : null,
            ], 500);
        }
    }

    /**
     * Récupérer la dernière position enregistrée pour un trajet.
     *
     * @param  \App\Models\Trajet  $trajet
     * @return \Illuminate\Http\JsonResponse
     */
    public function latest(Trajet $trajet)
    {
        $mongoClient = MongoDB::getMongoClient();
        if (!$mongoClient) {
            return response()->json([
                'success' => false,
                'message' => 'Impossible de se connecter à la base de données',
            ], 500);
        }

        $session = null;
        
        try {
            // Démarrer une session MongoDB
            $session = $mongoClient->startSession();
            if (!$session) {
                throw new \Exception('Impossible de démarrer une session MongoDB');
            }
            
            $position = $trajet->positions()
                ->orderBy('recorded_at', 'desc')
                ->first();

            if (!$position) {
                return response()->json([
                    'success' => false,
                    'message' => 'Aucune position enregistrée pour ce trajet',
                ], 404);
            }

            // Formater les données de réponse
            $positionData = [
                'id' => (string) $position->_id,
                'trajet_id' => (string) $position->trajet_id,
                'latitude' => (float) $position->latitude,
                'longitude' => (float) $position->longitude,
                'speed' => isset($position->speed) ? (float) $position->speed : null,
                'heading' => isset($position->heading) ? (float) $position->heading : null,
                'accuracy' => isset($position->accuracy) ? (float) $position->accuracy : null,
                'altitude' => isset($position->altitude) ? (float) $position->altitude : null,
                'altitude_accuracy' => isset($position->altitude_accuracy) ? (float) $position->altitude_accuracy : null,
            ];

            // Gérer la date en fonction de son type
            if (isset($position->recorded_at)) {
                if ($position->recorded_at instanceof \MongoDB\BSON\UTCDateTime) {
                    $recordedAt = $position->recorded_at->toDateTime();
                    $positionData['recorded_at'] = $recordedAt->format('c');
                    $positionData['timestamp'] = (int) ($recordedAt->getTimestamp() * 1000);
                } elseif ($position->recorded_at instanceof \Carbon\Carbon) {
                    $positionData['recorded_at'] = $position->recorded_at->toIso8601String();
                    $positionData['timestamp'] = $position->recorded_at->getPreciseTimestamp(3);
                }
            }

            // Préparer les données du trajet
            $trajetData = [
                'id' => (string) $trajet->_id,
                'status' => $trajet->status->value,
            ];

            // Ajouter les dates du trajet si elles existent
            $dateFields = ['started_at', 'paused_at', 'resumed_at', 'ended_at'];
            foreach ($dateFields as $field) {
                if (isset($trajet->$field)) {
                    if ($trajet->$field instanceof \MongoDB\BSON\UTCDateTime) {
                        $trajetData[$field] = $trajet->$field->toDateTime()->format('c');
                    } elseif ($trajet->$field instanceof \Carbon\Carbon) {
                        $trajetData[$field] = $trajet->$field->toIso8601String();
                    }
                } else {
                    $trajetData[$field] = null;
                }
            }

            return response()->json([
                'success' => true,
                'data' => [
                    'position' => $positionData,
                    'trajet' => $trajetData,
                ]
            ]);
        } catch (\Exception $e) {
            Log::error('Erreur lors de la récupération de la dernière position: ' . $e->getMessage());
            
            return response()->json([
                'success' => false,
                'message' => 'Une erreur est survenue lors de la récupération de la dernière position',
                'error' => config('app.debug') ? $e->getMessage() : null,
            ], 500);
        } finally {
            // Toujours fermer la session si elle existe
            if ($session) {
                $session->endSession();
            }
        }
    }

    /**
     * Supprimer toutes les positions d'un trajet.
     *
     * @param  \App\Models\Trajet  $trajet
     * @return \Illuminate\Http\JsonResponse
     */
    public function destroyAll(Trajet $trajet)
    {
        // Démarrer une session MongoDB
        $session = MongoDB::getMongoClient()->startSession();
        
        try {
            // Démarrer une transaction
            $session->startTransaction();
            
            try {
                // Vérifier si l'utilisateur est autorisé à effectuer cette action
                if (!auth()->user()->hasRole('admin') && auth()->id() !== $trajet->user_id) {
                    return response()->json([
                        'success' => false,
                        'message' => 'Non autorisé',
                    ], 403);
                }

                // Supprimer toutes les positions du trajet
                $count = $trajet->positions()->delete();

                // Réinitialiser les informations de position du trajet
                $trajet->update([
                    'driver_latitude' => null,
                    'driver_longitude' => null,
                    'driver_heading' => null,
                    'driver_speed' => null,
                    'driver_location_updated_at' => null,
                ]);

                // Valider la transaction
                $session->commitTransaction();

                return response()->json([
                    'success' => true,
                    'message' => "$count positions ont été supprimées avec succès",
                    'data' => [
                        'deleted_count' => $count,
                    ],
                ]);
            } catch (\Exception $e) {
                // Annuler la transaction en cas d'erreur
                $session->abortTransaction();
                throw $e;
            }
        } catch (\Exception $e) {
            Log::error('Erreur lors de la suppression des positions: ' . $e->getMessage());
            
            return response()->json([
                'success' => false,
                'message' => 'Une erreur est survenue lors de la suppression des positions',
                'error' => config('app.debug') ? $e->getMessage() : null,
            ], 500);
        } finally {
            // Toujours fermer la session
            $session->endSession();
        }
    }
}
