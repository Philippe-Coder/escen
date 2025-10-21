<?php

namespace App\Http\Controllers;

use App\Enums\TypeTrajetEnum;
use App\Enums\TypeVehicleEnum;
use App\Enums\VehicleValidationStatutEnum;
use App\Enums\TripStatutEnum;
use App\Enums\UserValidationStatutEnum;
use App\Models\Trajet;
use App\Models\Vehicle;
use App\Models\User;
use App\Models\Activity;
use App\Models\Setting;
use Carbon\Carbon;
use MongoDB\BSON\UTCDateTime;
use Illuminate\Http\{JsonResponse, RedirectResponse, Request, Response};
use Illuminate\Support\Facades\{Auth, Log, Storage};
use Illuminate\View\View;
use stdClass;
use Throwable;

/**
{{ ... }}
 * Contrôleur responsable de la gestion du tableau de bord.
 */
class DashboardController extends Controller
{
    /**
     * Affiche le tableau de bord avec les statistiques et les listes récentes.
     *
     * @return View La vue du tableau de bord avec les statistiques et les listes.
     */
    public function index(): View
    {
        // Récupération des véhicules avec une approche compatible MongoDB
        $vehicles = collect();
        
        try {
            $vehiclesData = Vehicle::raw(function($collection) {
                return $collection->aggregate([
                    [
                        '$lookup' => [
                            'from' => 'users',
                            'localField' => 'user_id',
                            'foreignField' => '_id',
                            'as' => 'user'
                        ]
                    ],
                    [
                        '$match' => [
                            'user.church_id' => Auth::user()?->church_id,
                            'status' => VehicleValidationStatutEnum::PENDING->value
                        ]
                    ],
                    [
                        '$sort' => ['validated_at' => -1]
                    ],
                    [
                        '$limit' => 5
                    ]
                ]);
            });
            
            $vehicles = collect($vehiclesData)->groupBy('type');
        } catch (\Exception $e) {
            Log::error('Erreur lors de la récupération des véhicules: ' . $e->getMessage());
        }

        // Statistiques compatibles MongoDB
        $startOfDay = today()->startOfDay()->toDateTimeString();
        $endOfDay = today()->endOfDay()->toDateTimeString();
        
        // Utilisation de la collection MongoDB directement
        $userCollection = app('db')->getCollection('users');
        $trajetCollection = app('db')->getCollection('trajets');
        $activityCollection = app('db')->getCollection('activities');
        $vehicleCollection = app('db')->getCollection('vehicles');

        // Récupération des statistiques des utilisateurs
        $usersToday = $userCollection->count([
            'created_at' => [
                '$gte' => new UTCDateTime(strtotime($startOfDay) * 1000),
                '$lte' => new UTCDateTime(strtotime($endOfDay) * 1000)
            ]
        ]);

        $pendingUsers = $userCollection->count([
            'status' => UserValidationStatutEnum::PENDING->value
        ]);

        $activeUsers = $userCollection->count([
            'status' => UserValidationStatutEnum::ACCEPTED->value,
            'is_active' => true
        ]);

        // Récupération des derniers utilisateurs avec Eloquent pour avoir les casts corrects
        $lastUsers = User::query()
            ->with('images') // Charger les images
            ->latest()
            ->limit(5)
            ->get();

        // Récupération des statistiques des trajets
        $tripsToday = $trajetCollection->count([
            'created_at' => [
                '$gte' => new UTCDateTime(strtotime($startOfDay) * 1000),
                '$lte' => new UTCDateTime(strtotime($endOfDay) * 1000)
            ]
        ]);

        $activeTrips = $trajetCollection->count([
            'status' => [
                '$in' => [
                    TripStatutEnum::IN_PROGRESS->value,
                    TripStatutEnum::PAUSED->value
                ]
            ]
        ]);

        $completedTrips = $trajetCollection->count([
            'status' => TripStatutEnum::ENDED->value
        ]);

        // Récupération des statistiques des activités
        $activitiesToday = $activityCollection->count([
            'created_at' => [
                '$gte' => new UTCDateTime(strtotime($startOfDay) * 1000),
                '$lte' => new UTCDateTime(strtotime($endOfDay) * 1000)
            ]
        ]);

        // Récupération des activités récentes
        $recentActivitiesData = Activity::raw(function($collection) {
            return $collection->aggregate([
                [
                    '$addFields' => [
                        'id_string' => ['$toString' => '$_id']
                    ]
                ],
                [
                    '$lookup' => [
                        'from' => 'trajets',
                        'let' => ['activity_id' => '$_id', 'activity_id_string' => '$id_string'],
                        'pipeline' => [
                            [
                                '$match' => [
                                    '$expr' => [
                                        '$or' => [
                                            ['$eq' => ['$activity_id', '$$activity_id']],
                                            ['$eq' => ['$activity_id', '$$activity_id_string']]
                                        ]
                                    ]
                                ]
                            ]
                        ],
                        'as' => 'trajets'
                    ]
                ],
                [
                    '$lookup' => [
                        'from' => 'images',
                        'localField' => 'image_id',
                        'foreignField' => '_id',
                        'as' => 'image'
                    ]
                ],
                [
                    '$addFields' => [
                        'trajets_count' => ['$size' => '$trajets'],
                        'image' => ['$arrayElemAt' => ['$image', 0]]
                    ]
                ],
                [
                    '$sort' => ['created_at' => -1]
                ],
                [
                    '$limit' => 5
                ]
            ]);
        });

        // Récupération des activités populaires avec la date du dernier trajet
        $popularActivitiesData = Activity::raw(function($collection) {
            return $collection->aggregate([
                [
                    '$addFields' => [
                        'id_string' => ['$toString' => '$_id']
                    ]
                ],
                [
                    '$lookup' => [
                        'from' => 'trajets',
                        'let' => ['activity_id' => '$_id', 'activity_id_string' => '$id_string'],
                        'pipeline' => [
                            [
                                '$match' => [
                                    '$expr' => [
                                        '$or' => [
                                            ['$eq' => ['$activity_id', '$$activity_id']],
                                            ['$eq' => ['$activity_id', '$$activity_id_string']]
                                        ]
                                    ]
                                ]
                            ]
                        ],
                        'as' => 'trajets'
                    ]
                ],
                [
                    '$lookup' => [
                        'from' => 'images',
                        'localField' => 'image_id',
                        'foreignField' => '_id',
                        'as' => 'image'
                    ]
                ],
                [
                    '$addFields' => [
                        'trajets_count' => ['$size' => '$trajets'],
                        'image' => ['$arrayElemAt' => ['$image', 0]],
                        'last_trip_at' => [
                            '$max' => '$trajets.created_at'
                        ]
                    ]
                ],
                [
                    '$sort' => ['trajets_count' => -1]
                ],
                [
                    '$limit' => 5
                ]
            ]);
        });

        // Conversion des résultats en collections et formatage des données
        $recentActivities = collect($recentActivitiesData)->map(function($activity) {
            return [
                '_id' => $activity['_id'],
                'name' => $activity['name'] ?? 'Activité sans nom',
                'created_at' => $activity['created_at'] ?? null,
                'trajets_count' => $activity['trajets_count'] ?? 0,
                'image' => !empty($activity['image']) ? [
                    'image_path' => $activity['image']['image_path'] ?? null
                ] : null
            ];
        });

        $popularActivities = collect($popularActivitiesData)->map(function($activity) {
            return [
                '_id' => $activity['_id'],
                'name' => $activity['name'] ?? 'Activité sans nom',
                'created_at' => $activity['created_at'] ?? null,
                'trajets_count' => $activity['trajets_count'] ?? 0,
                'last_trip_at' => isset($activity['last_trip_at']) ? $activity['last_trip_at']->toDateTime() : null,
                'image' => !empty($activity['image']) ? [
                    'image_path' => $activity['image']['image_path'] ?? null
                ] : null
            ];
        });

        // Statistiques détaillées des utilisateurs
        $acceptedUsers = $userCollection->count([
            'status' => UserValidationStatutEnum::ACCEPTED->value
        ]);
        
        $rejectedUsers = $userCollection->count([
            'status' => UserValidationStatutEnum::REFUSED->value
        ]);

        // Compter les utilisateurs sans statut (probablement acceptés par défaut)
        $usersWithoutStatus = $userCollection->count([
            '$or' => [
                ['status' => ['$exists' => false]],
                ['status' => null]
            ]
        ]);

        // Debug : voir les différents statuts présents
        $statusDistribution = $userCollection->aggregate([
            [
                '$group' => [
                    '_id' => '$status',
                    'count' => ['$sum' => 1]
                ]
            ]
        ])->toArray();
        
        Log::info('Distribution des statuts utilisateurs:', $statusDistribution);

        // Statistiques détaillées des véhicules
        $verifiedVehicles = $vehicleCollection->count([
            'status' => VehicleValidationStatutEnum::ACCEPTED->value
        ]);
        
        $rejectedVehicles = $vehicleCollection->count([
            'status' => VehicleValidationStatutEnum::REFUSED->value
        ]);

        $stats = [
            // Statistiques des utilisateurs
            'total_users' => $userCollection->count(),
            'users_today' => $usersToday,
            'pending_users' => $pendingUsers,
            'accepted_users' => $acceptedUsers + $usersWithoutStatus, // Inclure les utilisateurs sans statut comme acceptés
            'rejected_users' => $rejectedUsers,
            'active_users' => $activeUsers,
            'last_users' => $lastUsers,
            
            // Statistiques des trajets
            'total_trips' => $trajetCollection->count(),
            'trips_today' => $tripsToday,
            'active_trips' => $activeTrips,
            'completed_trips' => $completedTrips,
            
            // Statistiques des activités
            'total_activities' => $activityCollection->count(),
            'activities_today' => $activitiesToday,
            'recent_activities' => $recentActivities,
            'popular_activities' => $popularActivities,
                
            // Statistiques des véhicules
            'total_vehicles' => $vehicleCollection->count(),
            'pending_vehicles' => $vehicleCollection->count([
                'status' => VehicleValidationStatutEnum::PENDING->value
            ]),
            'verified_vehicles' => $verifiedVehicles,
            'rejected_vehicles' => $rejectedVehicles,
            'active_vehicles' => $vehicleCollection->count([
                'status' => VehicleValidationStatutEnum::ACCEPTED->value
            ]),
        ];

        // Récupérer la clé Google Maps depuis la configuration en base si disponible (par name ou code)
        $settingModel = Setting::query()->firstWhere('name', Setting::GOOGLE_MAPS_API_KEY)
            ?: Setting::query()->firstWhere('code', 'GOOGLE_MAPS_API_KEY');
        $gmKeyFromSetting = optional($settingModel)->value;
        $gmKey = $gmKeyFromSetting ?: (config('services.google.maps.key') ?: env('GOOGLE_MAPS_API_KEY'));

        return view('dashboard.dashboard', [
            'vehicles' => $vehicles,
            'stats' => $stats,
            'recentActivities' => $recentActivities,
            'popularActivities' => $popularActivities,
            'gmKey' => $gmKey,
        ]);
    }

    /**
     * Récupère les trajets actifs avec leurs positions GPS pour la carte du dashboard
     *
     * @return JsonResponse
     */
    public function activeTripsWithPositions(): JsonResponse
    {
        try {
            $activeTrips = Trajet::whereIn('status', [
                TripStatutEnum::IN_PROGRESS,
                TripStatutEnum::PAUSED
            ])
            ->whereNotNull('driver_latitude')
            ->whereNotNull('driver_longitude')
            ->with([
                'initiator:_id,firstname,lastname,avatar',
                'activity:_id,name',
                'vehicle:_id,brand,model,color,type'
            ])
            ->get()
            ->map(function ($trajet) {
                return [
                    'id' => $trajet->id,
                    'status' => $trajet->status->value,
                    'status_label' => $trajet->status->translated(),
                    'position' => [
                        'lat' => (float) $trajet->driver_latitude,
                        'lng' => (float) $trajet->driver_longitude,
                        'heading' => $trajet->driver_heading ? (float) $trajet->driver_heading : null,
                        'speed' => $trajet->driver_speed ? (float) $trajet->driver_speed : null,
                        'updated_at' => $trajet->driver_location_updated_at ? 
                            $trajet->driver_location_updated_at->toIso8601String() : null,
                    ],
                    'driver' => [
                        'name' => $trajet->initiator ? $trajet->initiator->firstname . ' ' . $trajet->initiator->lastname : 'Conducteur inconnu',
                        'avatar' => $trajet->initiator && $trajet->initiator->avatar ? 
                            Storage::url($trajet->initiator->avatar) : null,
                    ],
                    'activity' => [
                        'name' => $trajet->activity ? $trajet->activity->name : 'Activité inconnue',
                    ],
                    'vehicle' => $trajet->vehicle ? [
                        'brand' => $trajet->vehicle->brand,
                        'model' => $trajet->vehicle->model,
                        'color' => $trajet->vehicle->color,
                        'type' => $trajet->vehicle->type,
                    ] : null,
                    'started_at' => $trajet->started_at ? $trajet->started_at->toIso8601String() : null,
                    'paused_at' => $trajet->paused_at ? $trajet->paused_at->toIso8601String() : null,
                ];
            });

            return response()->json([
                'success' => true,
                'data' => $activeTrips,
                'count' => $activeTrips->count(),
            ]);

        } catch (\Exception $e) {
            Log::error('Erreur lors de la récupération des trajets actifs: ' . $e->getMessage());
            
            return response()->json([
                'success' => false,
                'message' => 'Erreur lors de la récupération des trajets actifs',
                'error' => config('app.debug') ? $e->getMessage() : null,
            ], 500);
        }
    }

    /**
     * Récupère les trajets en fonction de leur type.
     *
     * @param TypeTrajetEnum|null $type Le type de trajet (par défaut : ONEWAY).
     * @return Response La réponse avec les trajets récupérés ou une erreur.
     */
    public function trajets($type = null): JsonResponse
    {
        try {
            // Conversion du type en enum si c'est une chaîne
            if (is_string($type)) {
                $type = TypeTrajetEnum::tryFrom($type) ?? TypeTrajetEnum::ONEWAY;
            }
            
            // Définit le type par défaut si non spécifié
            $type = $type ?? TypeTrajetEnum::ONEWAY;

            // Requête pour récupérer les trajets
            $query = Trajet::query()
                ->with([
                    'initiator:id,lastname,firstname',
                    'activity:id,name',
                    'activity.image:image_path'
                ])
                ->orderByDesc('created_at')
                ->where('type', $type)
                ->whereDate('departure_time', today())
                ->limit(5);

            $result = [];
            
            // Parcours des trajets pour formater les données
            foreach ($query->get() as $trajet) {
                $status = (object) [
                    'color' => $trajet->status->getColor(),
                    'label' => $trajet->status->translated()
                ];

                $activity = $trajet->activity;
                $imagePath = optional($activity)->image ? $activity->image->image_path : null;

                $result[] = (object) [
                    'image' => $imagePath ? Storage::url($imagePath) : '',
                    'initiator' => optional($trajet->initiator)->getFullName() ?? '',
                    'activityName' => optional($activity)->name ?? '',
                    'date' => formatDatetimeBasedOnLocale($trajet->created_at),
                    'places' => $trajet->places,
                    'url' => route('trips.show', $trajet),
                    'status' => $status
                ];
            }

            return response()->json([
                'success' => true,
                'data' => $result
            ]);
            
        } catch (Throwable $e) {
            return response()->json([
                'success' => false,
                'message' => $e->getMessage()
            ], 500);
        }
    }

    /**
     * Récupère la répartition des véhicules par type.
     *
     * @return JsonResponse La réponse JSON contenant le nombre de véhicules par type.
     */
    public function vehiclesRepartition(): JsonResponse
    {
        try {
            // Utiliser une approche plus simple et rapide
            $data = [
                TypeVehicleEnum::VOITURE->translated() => 0,
                TypeVehicleEnum::MOTO->translated() => 0,
                TypeVehicleEnum::BUS->translated() => 0,
                TypeVehicleEnum::TRICYCLE->translated() => 0,
            ];

            // Requête simplifiée avec Eloquent
            $vehicles = Vehicle::where('status', 'like', 'Acceptée%')
                ->select('type')
                ->get()
                ->groupBy('type');

            // Compter par type
            foreach ($vehicles as $type => $vehicleGroup) {
                $count = $vehicleGroup->count();
                
                // Mapper les types vers leurs traductions
                switch ($type) {
                    case TypeVehicleEnum::VOITURE->value:
                        $data[TypeVehicleEnum::VOITURE->translated()] = $count;
                        break;
                    case TypeVehicleEnum::MOTO->value:
                        $data[TypeVehicleEnum::MOTO->translated()] = $count;
                        break;
                    case TypeVehicleEnum::BUS->value:
                        $data[TypeVehicleEnum::BUS->translated()] = $count;
                        break;
                    case TypeVehicleEnum::TRICYCLE->value:
                        $data[TypeVehicleEnum::TRICYCLE->translated()] = $count;
                        break;
                }
            }

            return response()->json([
                'success' => true,
                'data' => $data
            ]);
            
        } catch (\Exception $e) {
            Log::error('Erreur lors de la récupération de la répartition des véhicules: ' . $e->getMessage());
            
            // Fallback avec des données par défaut
            return response()->json([
                'success' => true,
                'data' => [
                    TypeVehicleEnum::VOITURE->translated() => 0,
                    TypeVehicleEnum::MOTO->translated() => 0,
                    TypeVehicleEnum::BUS->translated() => 0,
                    TypeVehicleEnum::TRICYCLE->translated() => 0,
                ]
            ]);
        }
    }
}