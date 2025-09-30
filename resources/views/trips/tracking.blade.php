@extends('layouts.app')

@section('title', 'Suivi du trajet #' . $trajet->id)

@section('styles')
    <link href="{{ asset('css/trip-tracking.css') }}" rel="stylesheet">
    <style>
        #map {
            height: 500px;
            width: 100%;
            border-radius: 8px;
            box-shadow: 0 2px 4px rgba(0,0,0,0.1);
        }
        .trip-info {
            background: #f8f9fa;
            border-radius: 8px;
            padding: 20px;
            margin-bottom: 20px;
        }
        .driver-position-info {
            background: #fff;
            border-radius: 8px;
            padding: 15px;
            margin-top: 20px;
            box-shadow: 0 1px 3px rgba(0,0,0,0.1);
        }
        .position-meta {
            display: flex;
            justify-content: space-between;
            margin-top: 10px;
            color: #6c757d;
            font-size: 0.9em;
        }
        .last-updated {
            font-style: italic;
            color: #6c757d;
            margin-top: 10px;
            text-align: right;
        }
    </style>
@endsection

@section('content')
<div class="container py-4">
    <div class="row">
        <div class="col-md-8">
            <h2 class="mb-4">Suivi du trajet #{{ $trajet->id }}</h2>
            
            <div class="trip-info">
                <div class="d-flex justify-content-between align-items-center mb-3">
                    <h4 class="mb-0">
                        {{ $trajet->departure_location }} 
                        <i class="fas fa-arrow-right mx-2"></i> 
                        {{ $trajet->arrival_location }}
                    </h4>
                    <span class="badge bg-{{ $trajet->status->color() }}">
                        {{ $trajet->status->label() }}
                    </span>
                </div>
                
                <div class="row">
                    <div class="col-md-6">
                        <p class="mb-1">
                            <i class="far fa-calendar-alt me-2"></i>
                            {{ $trajet->departure_time->format('d/m/Y H:i') }}
                        </p>
                        <p class="mb-1">
                            <i class="fas fa-user me-2"></i>
                            {{ $trajet->driver->name }}
                        </p>
                    </div>
                    <div class="col-md-6">
                        <p class="mb-1">
                            <i class="fas fa-car me-2"></i>
                            {{ $trajet->vehicle->brand }} {{ $trajet->vehicle->model }} ({{ $trajet->vehicle->license_plate }})
                        </p>
                        <p class="mb-1">
                            <i class="fas fa-users me-2"></i>
                            {{ $trajet->passengers_count }} / {{ $trajet->available_seats + $trajet->passengers_count }} places
                        </p>
                    </div>
                </div>
            </div>
            
            <div class="card mb-4">
                <div class="card-header d-flex justify-content-between align-items-center">
                    <h5 class="mb-0">Carte de suivi en direct</h5>
                    <div>
                        <span id="connection-status" class="badge bg-secondary">
                            <i class="fas fa-circle-notch fa-spin"></i> Connexion...
                        </span>
                    </div>
                </div>
                <div class="card-body p-0">
                    <div id="map"></div>
                    <div class="last-updated p-2" id="last-updated">
                        Dernière mise à jour: --:--:--
                    </div>
                </div>
            </div>
            
            <div class="driver-position-info">
                <h5>Position actuelle</h5>
                <div class="position-meta">
                    <span id="position-coords">Latitude: --, Longitude: --</span>
                    <span id="position-speed">Vitesse: -- km/h</span>
                </div>
                <div class="position-meta">
                    <span id="position-accuracy">Précision: -- m</span>
                    <span id="position-heading">Direction: --°</span>
                </div>
            </div>
        </div>
        
        <div class="col-md-4">
            <div class="card">
                <div class="card-header">
                    <h5 class="mb-0">Détails du trajet</h5>
                </div>
                <div class="card-body">
                    <h6>Informations</h6>
                    <ul class="list-group list-group-flush mb-3">
                        <li class="list-group-item d-flex justify-content-between align-items-center">
                            <span><i class="fas fa-route me-2"></i> Distance</span>
                            <span class="badge bg-primary rounded-pill" id="trip-distance">-- km</span>
                        </li>
                        <li class="list-group-item d-flex justify-content-between align-items-center">
                            <span><i class="far fa-clock me-2"></i> Durée estimée</span>
                            <span class="badge bg-primary rounded-pill" id="trip-duration">-- min</span>
                        </li>
                        <li class="list-group-item d-flex justify-content-between align-items-center">
                            <span><i class="fas fa-gas-pump me-2"></i> Consommation estimée</span>
                            <span class="badge bg-primary rounded-pill" id="trip-fuel">-- L</span>
                        </li>
                    </ul>
                    
                    <h6>Passagers</h6>
                    <div class="list-group mb-3" id="passengers-list">
                        @forelse($trajet->passengers as $passenger)
                            <div class="list-group-item d-flex align-items-center">
                                <img src="{{ $passenger->avatar_url }}" 
                                     alt="{{ $passenger->name }}" 
                                     class="rounded-circle me-3" 
                                     width="40" 
                                     height="40"">
                                <div>
                                    <h6 class="mb-0">{{ $passenger->name }}</h6>
                                    <small class="text-muted">
                                        {{ $passenger->pivot->pickup_location }}
                                    </small>
                                </div>
                            </div>
                        @empty
                            <div class="alert alert-info mb-0">
                                Aucun passager pour ce trajet.
                            </div>
                        @endforelse
                    </div>
                    
                    <div class="d-grid gap-2">
                        <a href="{{ route('trips.show', $trajet) }}" class="btn btn-outline-primary">
                            <i class="fas fa-arrow-left me-2"></i> Retour aux détails
                        </a>
                        @if(auth()->id() === $trajet->driver_id)
                            <button type="button" class="btn btn-warning" id="btn-pause-trip" data-status="{{ $trajet->status === \App\Enums\TripStatus::PAUSED ? 'resume' : 'pause' }}">
                                <i class="fas fa-pause me-2"></i>
                                <span>{{ $trajet->status === \App\Enums\TripStatus::PAUSED ? 'Reprendre le trajet' : 'Mettre en pause' }}</span>
                            </button>
                            @if($trajet->status === \App\Enums\TripStatus::IN_PROGRESS || $trajet->status === \App\Enums\TripStatus::PAUSED)
                                <button type="button" class="btn btn-danger" id="btn-end-trip">
                                    <i class="fas fa-flag-checkered me-2"></i> Terminer le trajet
                                </button>
                            @endif
                        @endif
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection

@section('scripts')
    <!-- Inclure la bibliothèque Google Maps -->
    <script src="https://maps.googleapis.com/maps/api/js?key={{ config('services.google.maps.key') }}&libraries=geometry,places"></script>
    
    <!-- Inclure la bibliothèque Laravel Echo pour le temps réel -->
    <script src="{{ asset('js/app.js') }}"></script>
    
    <!-- Inclure notre script de suivi en temps réel -->
    <script src="{{ asset('js/realtime-tracking.js') }}"></script>
    
    <script>
        // Initialiser la carte Google Maps
        let map;
        let directionsService;
        let directionsRenderer;
        let driverMarker = null;
        let routePolyline = null;
        let watchId = null;
        
        // Données du trajet
        const tripData = @json([
            'id' => $trajet->id,
            'start_lat' => $trajet->start_location->getLat(),
            'start_lng' => $trajet->start_location->getLng(),
            'end_lat' => $trajet->end_location->getLat(),
            'end_lng' => $trajet->end_location->getLng(),
            'waypoints' => $trajet->waypoints->map(function($waypoint) {
                return [
                    'lat' => $waypoint->location->getLat(),
                    'lng' => $waypoint->location->getLng(),
                    'name' => $waypoint->name,
                ];
            }),
            'driver_position' => $trajet->driver_position ? [
                'lat' => $trajet->driver_position->getLat(),
                'lng' => $trajet->driver_position->getLng(),
                'heading' => $trajet->driver_heading,
                'speed' => $trajet->driver_speed,
                'updated_at' => $trajet->driver_location_updated_at ? $trajet->driver_location_updated_at->toIso8601String() : null,
            ] : null,
        ]);
        
        // Initialiser la carte
        function initMap() {
            // Créer la carte centrée sur le point de départ
            map = new google.maps.Map(document.getElementById('map'), {
                zoom: 12,
                center: {
                    lat: parseFloat(tripData.start_lat),
                    lng: parseFloat(tripData.start_lng)
                },
                mapTypeId: google.maps.MapTypeId.ROADMAP,
                disableDefaultUI: false,
                zoomControl: true,
                mapTypeControl: false,
                scaleControl: true,
                streetViewControl: false,
                rotateControl: true,
                fullscreenControl: true
            });
            
            // Initialiser le service de directions
            directionsService = new google.maps.DirectionsService();
            directionsRenderer = new google.maps.DirectionsRenderer({
                map: map,
                suppressMarkers: true,
                polylineOptions: {
                    strokeColor: '#4285F4',
                    strokeOpacity: 0.8,
                    strokeWeight: 4
                }
            });
            
            // Calculer et afficher l'itinéraire
            calculateAndDisplayRoute();
            
            // Initialiser le suivi en temps réel
            initRealTimeTracking();
        }
        
        // Calculer et afficher l'itinéraire
        function calculateAndDisplayRoute() {
            const waypoints = tripData.waypoints.map(waypoint => ({
                location: new google.maps.LatLng(waypoint.lat, waypoint.lng),
                stopover: true
            }));
            
            const request = {
                origin: new google.maps.LatLng(tripData.start_lat, tripData.start_lng),
                destination: new google.maps.LatLng(tripData.end_lat, tripData.end_lng),
                waypoints: waypoints,
                travelMode: google.maps.TravelMode.DRIVING,
                optimizeWaypoints: true,
                provideRouteAlternatives: false
            };
            
            directionsService.route(request, (response, status) => {
                if (status === 'OK') {
                    directionsRenderer.setDirections(response);
                    
                    // Mettre à jour les informations de distance et de durée
                    const route = response.routes[0];
                    const distance = route.legs.reduce((total, leg) => total + leg.distance.value, 0) / 1000;
                    const duration = route.legs.reduce((total, leg) => total + leg.duration.value, 0) / 60;
                    
                    document.getElementById('trip-distance').textContent = distance.toFixed(1) + ' km';
                    document.getElementById('trip-duration').textContent = Math.round(duration) + ' min';
                    
                    // Estimation de la consommation de carburant (environ 6L/100km en moyenne)
                    const fuelConsumption = (distance * 6 / 100).toFixed(1);
                    document.getElementById('trip-fuel').textContent = fuelConsumption + ' L';
                    
                    // Ajouter des marqueurs pour les points d'arrêt
                    addRouteMarkers(route);
                    
                    // Si une position de conducteur existe, l'afficher
                    if (tripData.driver_position) {
                        updateDriverPosition(tripData.driver_position);
                    }
                } else {
                    console.error('Erreur lors du calcul de l\'itinéraire:', status);
                }
            });
        }
        
        // Ajouter des marqueurs pour les points d'arrêt
        function addRouteMarkers(route) {
            // Marqueur de départ
            new google.maps.Marker({
                position: route.legs[0].start_location,
                map: map,
                icon: {
                    path: google.maps.SymbolPath.CIRCLE,
                    scale: 8,
                    fillColor: '#34A853',
                    fillOpacity: 1,
                    strokeWeight: 2,
                    strokeColor: '#ffffff'
                },
                title: 'Point de départ'
            });
            
            // Marqueur d'arrivée
            const lastLeg = route.legs[route.legs.length - 1];
            new google.maps.Marker({
                position: lastLeg.end_location,
                map: map,
                icon: {
                    path: google.maps.SymbolPath.CIRCLE,
                    scale: 8,
                    fillColor: '#EA4335',
                    fillOpacity: 1,
                    strokeWeight: 2,
                    strokeColor: '#ffffff'
                },
                title: 'Point d\'arrivée'
            });
            
            // Marqueurs pour les points de passage
            for (let i = 0; i < tripData.waypoints.length; i++) {
                const waypoint = tripData.waypoints[i];
                new google.maps.Marker({
                    position: { lat: parseFloat(waypoint.lat), lng: parseFloat(waypoint.lng) },
                    map: map,
                    icon: {
                        path: google.maps.SymbolPath.CIRCLE,
                        scale: 6,
                        fillColor: '#4285F4',
                        fillOpacity: 1,
                        strokeWeight: 2,
                        strokeColor: '#ffffff'
                    },
                    title: waypoint.name || `Point de passage ${i + 1}`
                });
            }
        }
        
        // Initialiser le suivi en temps réel
        function initRealTimeTracking() {
            // Vérifier si l'utilisateur est le conducteur
            const isDriver = {{ auth()->id() === $trajet->driver_id ? 'true' : 'false' }};
            
            // Initialiser le suivi en temps réel
            const tracking = new RealTimeTracking({
                tripId: '{{ $trajet->id }}',
                authEndpoint: '{{ route('api.broadcasting.auth') }}',
                onLocationUpdate: updateDriverPosition,
                onError: (error) => {
                    console.error('Erreur de suivi en temps réel:', error);
                    updateConnectionStatus('error', 'Erreur de connexion');
                }
            });
            
            // Démarrer le suivi
            tracking.init()
                .then(() => {
                    updateConnectionStatus('success', 'Connecté');
                    
                    // Si l'utilisateur est le conducteur, démarrer le suivi de la position
                    if (isDriver && 'geolocation' in navigator) {
                        startTrackingDriverPosition(tracking);
                    }
                })
                .catch(error => {
                    console.error('Erreur lors de l\'initialisation du suivi:', error);
                    updateConnectionStatus('error', 'Erreur de connexion');
                });
            
            // Gestion des boutons d'action
            const btnPauseTrip = document.getElementById('btn-pause-trip');
            const btnEndTrip = document.getElementById('btn-end-trip');
            
            if (btnPauseTrip) {
                btnPauseTrip.addEventListener('click', () => {
                    const action = btnPauseTrip.dataset.status;
                    const isPausing = action === 'pause';
                    
                    fetch(`/api/trajets/{{ $trajet->id }}/status/${action}`, {
                        method: 'POST',
                        headers: {
                            'X-CSRF-TOKEN': '{{ csrf_token() }}',
                            'Accept': 'application/json',
                            'Content-Type': 'application/json',
                        },
                    })
                    .then(response => response.json())
                    .then(data => {
                        if (data.success) {
                            // Mettre à jour l'interface utilisateur
                            btnPauseTrip.dataset.status = isPausing ? 'resume' : 'pause';
                            btnPauseTrip.innerHTML = isPausing 
                                ? '<i class="fas fa-play me-2"></i><span>Reprendre le trajet</span>'
                                : '<i class="fas fa-pause me-2"></i><span>Mettre en pause</span>';
                            
                            // Mettre à jour le statut dans l'interface
                            const statusBadge = document.querySelector('.badge.bg-{{ $trajet->status->color() }}');
                            if (statusBadge) {
                                statusBadge.textContent = isPausing ? 'En pause' : 'En cours';
                                statusBadge.className = `badge bg-${isPausing ? 'warning' : 'success'}`;
                            }
                            
                            // Afficher un message de confirmation
                            showAlert(isPausing ? 'Trajet mis en pause' : 'Trajet repris', 'success');
                        } else {
                            throw new Error(data.message || 'Une erreur est survenue');
                        }
                    })
                    .catch(error => {
                        console.error('Erreur lors de la mise à jour du statut:', error);
                        showAlert(error.message || 'Erreur lors de la mise à jour du statut', 'danger');
                    });
                });
            }
            
            if (btnEndTrip) {
                btnEndTrip.addEventListener('click', () => {
                    if (!confirm('Êtes-vous sûr de vouloir terminer ce trajet ? Cette action est irréversible.')) {
                        return;
                    }
                    
                    fetch(`/api/trajets/{{ $trajet->id }}/status/end`, {
                        method: 'POST',
                        headers: {
                            'X-CSRF-TOKEN': '{{ csrf_token() }}',
                            'Accept': 'application/json',
                            'Content-Type': 'application/json',
                        },
                    })
                    .then(response => response.json())
                    .then(data => {
                        if (data.success) {
                            // Rediriger vers la page de détails avec un message de succès
                            window.location.href = '{{ route('trips.show', $trajet) }}?completed=1';
                        } else {
                            throw new Error(data.message || 'Une erreur est survenue');
                        }
                    })
                    .catch(error => {
                        console.error('Erreur lors de la fin du trajet:', error);
                        showAlert(error.message || 'Erreur lors de la fin du trajet', 'danger');
                    });
                });
            }
        }
        
        // Démarrer le suivi de la position du conducteur
        function startTrackingDriverPosition(tracking) {
            // Arrêter tout suivi existant
            if (watchId !== null) {
                navigator.geolocation.clearWatch(watchId);
            }
            
            // Options de suivi de la position
            const options = {
                enableHighAccuracy: true,
                timeout: 10000,
                maximumAge: 0
            };
            
            // Démarrer le suivi de la position
            watchId = navigator.geolocation.watchPosition(
                (position) => {
                    const { latitude, longitude, accuracy, speed, heading } = position.coords;
                    
                    // Mettre à jour la position du conducteur sur le serveur
                    tracking.updateDriverPosition({
                        latitude,
                        longitude,
                        accuracy,
                        speed: speed || 0,
                        heading: heading || 0
                    })
                    .then(response => {
                        if (response.success) {
                            console.log('Position mise à jour avec succès');
                        }
                    })
                    .catch(error => {
                        console.error('Erreur lors de la mise à jour de la position:', error);
                    });
                },
                (error) => {
                    console.error('Erreur de géolocalisation:', error);
                    updateConnectionStatus('warning', 'Erreur de géolocalisation');
                },
                options
            );
        }
        
        // Mettre à jour la position du conducteur sur la carte
        function updateDriverPosition(position) {
            const { lat, lng, heading, speed, accuracy, timestamp } = position;
            const positionDate = timestamp ? new Date(timestamp) : new Date();
            
            // Mettre à jour le marqueur du conducteur
            const driverPosition = new google.maps.LatLng(lat, lng);
            
            if (!driverMarker) {
                // Créer un nouveau marqueur si nécessaire
                driverMarker = new google.maps.Marker({
                    position: driverPosition,
                    map: map,
                    icon: {
                        path: google.maps.SymbolPath.FORWARD_CLOSED_ARROW,
                        scale: 6,
                        rotation: heading || 0,
                        fillColor: '#1A73E8',
                        fillOpacity: 1,
                        strokeWeight: 2,
                        strokeColor: '#ffffff'
                    },
                    title: 'Position actuelle du conducteur'
                });
                
                // Centrer la carte sur la position du conducteur
                map.panTo(driverPosition);
            } else {
                // Animer le déplacement du marqueur existant
                driverMarker.setPosition(driverPosition);
                
                // Mettre à jour la rotation si une direction est fournie
                if (heading !== undefined && heading !== null) {
                    driverMarker.setIcon({
                        path: google.maps.SymbolPath.FORWARD_CLOSED_ARROW,
                        scale: 6,
                        rotation: heading,
                        fillColor: '#1A73E8',
                        fillOpacity: 1,
                        strokeWeight: 2,
                        strokeColor: '#ffffff'
                    });
                }
                
                // Faire un léger déplacement de la carte pour suivre la position
                map.panTo(driverPosition);
            }
            
            // Mettre à jour les informations de position
            document.getElementById('position-coords').textContent = 
                `Lat: ${lat.toFixed(6)}, Lng: ${lng.toFixed(6)}`;
                
            if (speed !== undefined && speed !== null) {
                const speedKmh = (speed * 3.6).toFixed(1);
                document.getElementById('position-speed').textContent = 
                    `Vitesse: ${speedKmh} km/h`;
            }
            
            if (accuracy !== undefined && accuracy !== null) {
                document.getElementById('position-accuracy').textContent = 
                    `Précision: ${Math.round(accuracy)} m`;
            }
            
            if (heading !== undefined && heading !== null) {
                const directions = ['N', 'NNE', 'NE', 'ENE', 'E', 'ESE', 'SE', 'SSE', 'S', 'SSO', 'SO', 'OSO', 'O', 'ONO', 'NO', 'NNO'];
                const index = Math.round(heading / 22.5) % 16;
                document.getElementById('position-heading').textContent = 
                    `Direction: ${directions[index]} (${Math.round(heading)}°)`;
            }
            
            // Mettre à jour l'horodatage
            const options = { 
                hour: '2-digit', 
                minute: '2-digit', 
                second: '2-digit',
                hour12: false
            };
            const timeString = positionDate.toLocaleTimeString('fr-FR', options);
            document.getElementById('last-updated').textContent = 
                `Dernière mise à jour: ${timeString}`;
        }
        
        // Mettre à jour le statut de connexion
        function updateConnectionStatus(status, message) {
            const statusElement = document.getElementById('connection-status');
            if (!statusElement) return;
            
            // Supprimer toutes les classes de statut
            statusElement.className = 'badge';
            
            // Ajouter la classe appropriée
            switch (status) {
                case 'success':
                    statusElement.classList.add('bg-success');
                    break;
                case 'warning':
                    statusElement.classList.add('bg-warning', 'text-dark');
                    break;
                case 'error':
                    statusElement.classList.add('bg-danger');
                    break;
                default:
                    statusElement.classList.add('bg-secondary');
            }
            
            // Mettre à jour le message
            const icon = status === 'success' ? 'check-circle' : 
                        status === 'warning' ? 'exclamation-triangle' : 
                        status === 'error' ? 'times-circle' : 'circle-notch fa-spin';
            
            statusElement.innerHTML = `<i class="fas fa-${icon} me-1"></i> ${message}`;
        }
        
        // Afficher une alerte
        function showAlert(message, type = 'info') {
            // Supprimer les alertes existantes
            const existingAlerts = document.querySelectorAll('.alert-dismissible');
            existingAlerts.forEach(alert => alert.remove());
            
            // Créer une nouvelle alerte
            const alertDiv = document.createElement('div');
            alertDiv.className = `alert alert-${type} alert-dismissible fade show`;
            alertDiv.role = 'alert';
            alertDiv.innerHTML = `
                ${message}
                <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Fermer"></button>
            `;
            
            // Ajouter l'alerte en haut de la page
            const container = document.querySelector('.container.py-4');
            if (container) {
                container.insertBefore(alertDiv, container.firstChild);
            }
            
            // Fermer automatiquement après 5 secondes
            setTimeout(() => {
                const bsAlert = new bootstrap.Alert(alertDiv);
                bsAlert.close();
            }, 5000);
        }
        
        // Initialiser la carte lorsque la page est chargée
        document.addEventListener('DOMContentLoaded', () => {
            // Vérifier si l'API Google Maps est chargée
            if (typeof google === 'undefined' || typeof google.maps === 'undefined') {
                console.error('Google Maps API non chargée');
                updateConnectionStatus('error', 'Erreur de chargement de Google Maps');
                return;
            }
            
            initMap();
            
            // Afficher un message de bienvenue
            const isDriver = {{ auth()->id() === $trajet->driver_id ? 'true' : 'false' }};
            if (isDriver) {
                showAlert('Le suivi de votre position est activé. Votre position sera mise à jour automatiquement.', 'info');
            }
        });
    </script>
@endsection
