@extends('base', [
    'title' => __("Tableau de bord"),
    'page_name' => __("Tableau de bord"),
    'breadcrumbs' => [__('Tableau de bord')]
])

@php
    use Illuminate\Support\Facades\Storage;
@endphp

@push('styles')
    <link rel="stylesheet" href="{{ asset('assets/css/plugins/apexcharts.css') }}">
    <style>
        .card {
            border: none;
            box-shadow: 0 0 15px rgba(0, 0, 0, 0.05);
            margin-bottom: 24px;
            border-radius: 10px;
        }
        .card-header {
            background-color: #fff;
            border-bottom: 1px solid rgba(0, 0, 0, 0.05);
            padding: 1.25rem 1.5rem;
        }
        .card-title {
            font-weight: 600;
            margin-bottom: 0;
        }
        .avatar {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            width: 40px;
            height: 40px;
            font-size: 1rem;
        }
        .avatar img {
            width: 100%;
            height: 100%;
            object-fit: cover;
            border-radius: 50%;
        }
        .badge {
            font-weight: 500;
            padding: 0.35em 0.65em;
            font-size: 0.75em;
        }
        .table > :not(caption) > * > * {
            padding: 1rem 1.25rem;
        }
        .table th {
            font-weight: 600;
            color: #495057;
            text-transform: uppercase;
            font-size: 0.75rem;
            letter-spacing: 0.5px;
        }
    </style>
@endpush
@section('content')
    <!-- Statistiques principales -->
    @include('dashboard._stats')
    
    <!-- Carte Google Maps : Trajets en cours -->
<div class="card mb-4" style="box-shadow: 0 4px 24px rgba(66,133,244,0.12); border: 2px solid #4285F4;">
    <div class="card-header bg-primary text-white">
        <h4 class="card-title mb-0"> Carte interactive des trajets en cours</h4>
    </div>
    <div class="card-body position-relative" style="padding:0;">
        <div id="dashboard-map" style="height: 600px; width: 100%; border-radius: 0 0 8px 8px;"></div>
        <div id="trip-info-panel" style="display:none;position:absolute;top:20px;right:20px;width:380px;max-width:90vw;background:#fff;border-radius:8px;box-shadow:0 4px 24px rgba(66,133,244,0.15);z-index:10;padding:24px;overflow-y:auto;max-height:90%;">
            <button id="close-trip-panel" class="btn btn-sm btn-outline-danger mb-3 float-end">Fermer</button>
            <div id="trip-panel-content"></div>
        </div>
    </div>
</div>
<script>
let map;
let vehicleMarkers = {};
let tripPolylines = {};
let eventMarkers = {};
let infoPanel = document.getElementById('trip-info-panel');
let infoPanelContent = document.getElementById('trip-panel-content');

function fetchActiveTripsAndDisplay() {
    fetch("/api/trips/active")
        .then(response => response.json())
        .then(data => {
            if (!map) return;
            Object.values(vehicleMarkers).forEach(marker => marker.setMap(null));
            Object.values(tripPolylines).forEach(polyline => polyline.setMap(null));
            Object.values(eventMarkers).forEach(markerArr => markerArr.forEach(m => m.setMap(null)));
            vehicleMarkers = {};
            tripPolylines = {};
            eventMarkers = {};
            data.forEach(trip => {
                // Marqueur véhicule
                if(trip.driver_latitude && trip.driver_longitude) {
                    const marker = new google.maps.Marker({
                        position: { lat: parseFloat(trip.driver_latitude), lng: parseFloat(trip.driver_longitude) },
                        map,
                        icon: {
                            url: '/assets/images/vehicle.svg',
                            scaledSize: new google.maps.Size(36, 36)
                        },
                        title: `Trajet #${trip.id}`
                    });
                    marker.addListener('click', () => {
                        showTripPanel(trip);
                    });
                    vehicleMarkers[trip.id] = marker;
                }
                // Polyligne historique du trajet
                if(Array.isArray(trip.positions) && trip.positions.length > 1) {
                    const path = trip.positions.map(pos => ({lat: parseFloat(pos.latitude), lng: parseFloat(pos.longitude)}));
                    const polyline = new google.maps.Polyline({
                        path,
                        geodesic: true,
                        strokeColor: '#4285F4',
                        strokeOpacity: 0.7,
                        strokeWeight: 4,
                        map: map
                    });
                    tripPolylines[trip.id] = polyline;
                }
                // Marqueurs événements (pause, reprise, arrivée...)
                if(Array.isArray(trip.events) && trip.events.length > 0) {
                    eventMarkers[trip.id] = trip.events.map(ev => {
                        const evMarker = new google.maps.Marker({
                            position: {lat: parseFloat(ev.latitude), lng: parseFloat(ev.longitude)},
                            map,
                            icon: {
                                url: ev.type === 'pause' ? 'https://maps.google.com/mapfiles/ms/icons/yellow-dot.png' : ev.type === 'resume' ? 'https://maps.google.com/mapfiles/ms/icons/green-dot.png' : 'https://maps.google.com/mapfiles/ms/icons/red-dot.png',
                                scaledSize: new google.maps.Size(28,28)
                            },
                            title: `${ev.type} à ${ev.date}`
                        });
                        evMarker.addListener('click', () => {
                            new google.maps.InfoWindow({content: `<b>${ev.type.toUpperCase()}</b><br>${ev.date}<br>${ev.description||''}`}).open(map, evMarker);
                        });
                        return evMarker;
                    });
                }
            });
        });
}

function showTripPanel(trip) {
    if(!infoPanel) infoPanel = document.getElementById('trip-info-panel');
    if(!infoPanelContent) infoPanelContent = document.getElementById('trip-panel-content');
    infoPanel.style.display = 'block';
    infoPanelContent.innerHTML = `
        <h4>Trajet #${trip.id}</h4>
        <p><b>Départ :</b> ${trip.departure_location || 'N/A'}</p>
        <p><b>Arrivée :</b> ${trip.arrival_location || 'N/A'}</p>
        <p><b>Date/Heure :</b> ${trip.departure_time || 'N/A'}</p>
        <p><b>Statut :</b> <span class=\"badge bg-info\">${trip.status_label || 'En cours'}</span></p>
        <p><b>Conducteur :</b> ${trip.driver_name || 'N/A'}</p>
        <p><b>Véhicule :</b> ${trip.vehicle || 'N/A'}</p>
        <hr>
        <h5>Passagers</h5>
        <ul>${(trip.passengers||[]).map(p=>`<li>${p.name} (${p.email})</li>`).join('')||'<li>Aucun</li>'}</ul>
        <hr>
        <h5>Historique / Événements</h5>
        <ul>${(trip.events||[]).map(e=>`<li><b>${e.type}</b> à ${e.date} : ${e.description}</li>`).join('')||'<li>Aucun événement</li>'}</ul>
        <hr>
        <a href=\"/trajets/${trip.id}\" class=\"btn btn-primary\">Voir la fiche complète</a>
    `;
}

// Expose initMap globally for Google Maps callback
window.initMap = function() {
    try {
        // Vérifier si Google Maps est disponible
        if (typeof google === 'undefined' || !google.maps) {
            console.warn('Google Maps API non disponible - clé API invalide ou manquante');
            const el = document.getElementById('dashboard-map');
            if (el) {
                el.innerHTML = '<div class="text-center p-4"><i class="fas fa-map-marked-alt fa-3x text-muted mb-3"></i><br>' +
                    '<p class="text-muted">Carte non disponible<br><small>Veuillez configurer une clé API Google Maps valide</small></p></div>';
            }
            return;
        }

        map = new google.maps.Map(document.getElementById('dashboard-map'), {
            zoom: 12,
            center: { lat: 6.1319, lng: 1.2228 },
            mapTypeId: google.maps.MapTypeId.ROADMAP,
            styles: [
                            {
                                "featureType": "all",
                                "elementType": "labels.text.fill",
                                "stylers": [
                                    {
                                        "color": "#333333"
                                    }
                                ]
                            },
                            {
                                "featureType": "all",
                                "elementType": "labels.text.stroke",
                                "stylers": [
                                    {
                                        "color": "#ffffff"
                                    }
                                ]
                            },
                            {
                                "featureType": "administrative",
                                "elementType": "geometry",
                                "stylers": [
                                    {
                                        "color": "#e0e0e0"
                                    }
                                ]
                            },
                            {
                                "featureType": "administrative.country",
                                "elementType": "labels.text.fill",
                                "stylers": [
                                    {
                                        "color": "#2c3e50"
                                    }
                                ]
                            },
                            {
                                "featureType": "landscape",
                                "elementType": "geometry",
                                "stylers": [
                                    {
                                        "color": "#ffffff"
                                    }
                                ]
                            },
                            {
                                "featureType": "poi",
                                "elementType": "labels.text.fill",
                                "stylers": [
                                    {
                                        "color": "#34495e"
                                    }
                                ]
                            },
                            {
                                "featureType": "poi.park",
                                "elementType": "geometry",
                                "stylers": [
                                    {
                                        "color": "#a8e6a3"
                                    }
                                ]
                            },
                            {
                                "featureType": "road",
                                "elementType": "geometry",
                                "stylers": [
                                    {
                                        "color": "#ffffff"
                                    }
                                ]
                            },
                            {
                                "featureType": "road.arterial",
                                "elementType": "labels.text.fill",
                                "stylers": [
                                    {
                                        "color": "#2c3e50"
                                    }
                                ]
                            },
                            {
                                "featureType": "road.local",
                                "elementType": "labels.text.fill",
                                "stylers": [
                                    {
                                        "color": "#34495e"
                                    }
                                ]
                            },
                            {
                                "featureType": "transit",
                                "elementType": "labels.text.fill",
                                "stylers": [
                                    {
                                        "color": "#2980b9"
                                    }
                                ]
                            },
                            {
                                "featureType": "transit.line",
                                "elementType": "geometry",
                                "stylers": [
                                    {
                                        "color": "#3498db"
                                    }
                                ]
                            },
                            {
                                "featureType": "transit.station",
                                "elementType": "geometry",
                                "stylers": [
                                    {
                                        "color": "#ecf0f1"
                                    }
                                ]
                            },
                            {
                                "featureType": "water",
                                "elementType": "geometry",
                                "stylers": [
                                    {
                                        "color": "#74b9ff"
                                    }
                                ]
                            }
                        ]
            });

        const markers = {};
        const infoWindow = new google.maps.InfoWindow();
    const urlActiveTrips = "{{ route('dashboard.active-trips-positions') }}";
        fetch(urlActiveTrips)
            .then(response => response.json())
            .then(resp => {
                const trips = Array.isArray(resp) ? resp : (resp.data || []);
                trips.forEach(trip => {
                    const pos = trip.position || {};
                    if (typeof pos.lat === 'number' && typeof pos.lng === 'number') {
                        const marker = new google.maps.Marker({
                            position: { lat: pos.lat, lng: pos.lng },
                            map,
                            icon: {
                                url: '/assets/images/vehicle.svg',
                                scaledSize: new google.maps.Size(36, 36)
                            },
                            title: `Trajet #${trip.id}`
                        });
                        marker.addListener('click', () => showTripPanel(trip));
                        markers[trip.id] = marker;
                    }
                });
            })
            .catch(error => {
                console.error('Erreur de chargement des trajets actifs:', error);
                if (typeof notify === 'function') {
                    const TITLE_OUPS = "{{ __('Oups!') }}";
                    const MSG_ERR = "{{ __('Désolé, une erreur inattendue est survenue') }}";
                    const IMG_ERR = "{{ asset('assets/images/notification/danger.png') }}";
                    notify(TITLE_OUPS, MSG_ERR, 'danger', IMG_ERR);
                }
            });
    } catch (error) {
        console.error('Erreur lors de l\'initialisation de Google Maps:', error);
        const el = document.getElementById('dashboard-map');
        if (el) {
            el.innerHTML = '<div class="text-center p-4"><i class="fas fa-exclamation-triangle fa-3x text-warning mb-3"></i><br>' +
                '<p class="text-muted">Erreur de chargement de la carte<br><small>Veuillez vérifier la configuration Google Maps</small></p></div>';
        }
    }
}
            </script>
            
            <!-- Google Maps Error Handler -->
            <script>
                // Fonction appelée en cas d'erreur Google Maps
                window.gm_authFailure = function() {
                    console.error('Échec d\'authentification Google Maps - Clé API invalide');
                    const mapElement = document.getElementById('dashboard-map');
                    if (mapElement) {
                        mapElement.innerHTML = 
                            '<div class="text-center p-4"><i class="fas fa-key fa-3x text-danger mb-3"></i><br>' +
                            '<p class="text-danger">Clé API Google Maps invalide</p>' +
                            '<small class="text-muted">Veuillez configurer une clé API valide dans vos paramètres</small></div>';
                    }
                }
                
                // Vérifier si Google Maps API existe avant de charger
                window.addEventListener('error', function(e) {
                    if (e.message && e.message.includes('Google Maps')) {
                        console.error('Erreur Google Maps détectée:', e.message);
                        const mapElement = document.getElementById("dashboard-map");
                        if (mapElement && mapElement.innerHTML.trim() === '') {
                            mapElement.innerHTML = 
                                '<div class="text-center p-4"><i class="fas fa-exclamation-triangle fa-3x text-warning mb-3"></i><br>' +
                                '<p class="text-warning">Carte non disponible</p>' +
                                '<small class="text-muted">Erreur de chargement de l\'API Google Maps</small></div>';
                        }
                    }
                });
            </script>
            
            @php 
                // Priorité à la clé transmise par le contrôleur (base Setting), sinon config, sinon env
                $gmKeyFinal = ($gmKey ?? null) ?: (config('services.google.maps.key') ?: env('GOOGLE_MAPS_API_KEY'));
            @endphp
            @if(!empty($gmKeyFinal))
            <script async defer src="https://maps.googleapis.com/maps/api/js?key={{ $gmKeyFinal }}&callback=initMap" onerror="gm_authFailure()"></script>
            @else
            <script>
                // Afficher un message si aucune clé API n'est configurée (via config/services.php)
                document.addEventListener('DOMContentLoaded', function() {
                    const mapElement = document.getElementById('dashboard-map');
                    if (mapElement) {
                        mapElement.innerHTML = 
                            '<div class="text-center p-4"><i class="fas fa-cog fa-3x text-info mb-3"></i><br>' +
                            '<p class="text-info">Configuration requise</p>' +
                            '<small class="text-muted">Veuillez ajouter une clé API Google Maps dans vos paramètres</small></div>';
                    }
                });
            </script>
            @endif
        </div>
    </div>

    <!-- Derniers utilisateurs inscrits -->
    <div class="card mb-4">
        <div class="card-header d-flex justify-content-between align-items-center">
            <h5 class="card-title mb-0">Derniers utilisateurs inscrits</h5>
            <a href="{{ route('users.index') }}" class="btn btn-sm btn-outline-primary">Voir tout</a>
        </div>
        <div class="card-body">
            <div class="table-responsive">
                <table class="table table-hover">
                    <thead>
                        <tr>
                            <th>Nom</th>
                            <th>Email</th>
                            <th>Inscrit le</th>
                            <th>Statut</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($stats['last_users'] as $user)
                            <tr>
                                <td>
                                    <div class="d-flex align-items-center">
                                        <div class="avatar avatar-sm me-2">
                                            @if($user->images && $user->images->isNotEmpty())
                                       <img src="{{ Storage::url($user->images->first()->image_path) }}" 
                                           alt="{{ $user->getFullName() }}" 
                                           class="rounded-circle"
                                           onerror="this.src='{{ asset('assets/images/user/avatar-1.jpg') }}'">
                                            @else
                                                <img src="{{ asset("assets/images/user/avatar-1.jpg") }}" 
                                                     alt="{{ $user->getFullName() }}" 
                                                     class="rounded-circle">
                                            @endif
                                        </div>
                                        <span>{{ $user->getFullName() }}</span>
                                    </div>
                                </td>
                                <td>{{ $user->email }}</td>
                                <td>{{ $user->created_at->format('d/m/Y H:i') }}</td>
                                <td>
                                    @if($user->status)
                                        @switch($user->status->value)
                                            @case('Acceptée')
                                                <span class="badge bg-success">Accepté</span>
                                                @break
                                            @case('En attente')
                                                <span class="badge bg-warning">En attente</span>
                                                @break
                                            @case('Catégoriquement Refusée')
                                                <span class="badge bg-danger">Rejeté</span>
                                                @break
                                            @case('En attente de corrections')
                                                <span class="badge bg-info">Corrections</span>
                                                @break
                                            @case('Bani')
                                                <span class="badge bg-dark">Banni</span>
                                                @break
                                            @default
                                                <span class="badge bg-secondary">{{ $user->status->value }}</span>
                                        @endswitch
                                    @else
                                        <span class="badge bg-success">Accepté</span>
                                    @endif
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="4" class="text-center">Aucun utilisateur trouvé</td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>

    <!-- Activités -->
    @include('dashboard._activities')
    
    <div class="row">
        
        
            
            <!-- Répartition des véhicules -->
            @include('dashboard._vehicles-repartition')
            
            <!-- Statut des trajets -->
            <div class="card">
                <div class="card-header">
                    <h5 class="card-title mb-0">Statut des trajets</h5>
                </div>
                <div class="card-body">
                    <div class="d-flex justify-content-between mb-3">
                        <div class="text-center">
                            <h2 class="mb-0">{{ $stats['active_trips'] }}</h2>
                            <small class="text-muted">En cours</small>
                        </div>
                        <div class="text-center">
                            <h2 class="mb-0">{{ $stats['completed_trips'] }}</h2>
                            <small class="text-muted">Terminés</small>
                        </div>
                        <div class="text-center">
                            <h2 class="mb-0">{{ $stats['trips_today'] }}</h2>
                            <small class="text-muted">Aujourd'hui</small>
                        </div>
                    </div>
                    <div class="progress" style="height: 10px;">
                        @php
                            $total = $stats['active_trips'] + $stats['completed_trips'];
                            $activePercent = $total > 0 ? ($stats['active_trips'] / $total) * 100 : 0;
                            $completedPercent = $total > 0 ? ($stats['completed_trips'] / $total) * 100 : 0;
                        @endphp
                        <div class="progress-bar bg-success" role="progressbar" 
                             style="width: {{ $activePercent }}%" 
                             aria-valuenow="{{ $activePercent }}" 
                             aria-valuemin="0" 
                             aria-valuemax="100"
                             title="{{ $stats['active_trips'] }} trajets en cours">
                        </div>
                        <div class="progress-bar bg-info" 
                             role="progressbar" 
                             style="width: {{ $completedPercent }}%;" 
                             aria-valuenow="{{ $completedPercent }}" 
                             aria-valuemin="0" 
                             aria-valuemax="100"
                             title="{{ $stats['completed_trips'] }} trajets terminés">
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
@endsection

@section('script')
	<script src="{{ asset("assets/js/plugins/apexcharts.min.js") }}"></script>
	<script>
		function renderTrajets(trajets, position) {
			// return;
			const listGroup = document.querySelector(`#trajets-list-${position}`);
			listGroup.innerHTML = ''; // Clear existing list items

			trajets.forEach(trajet => {
				const listItem = document.createElement('li');
				listItem.classList.add('list-group-item');

				listItem.innerHTML = `
            <div class="d-flex align-items-center">
                <div class="flex-shrink-0">
                    <div class="avtar avtar-s border" data-bs-toggle="tooltip" data-bs-title="143 Posts" style="object-fit: cover">
                        <img style="width: inherit; height: inherit" alt="${trajet.image}"
                             src="${trajet.image}" onerror="this.src='{{ asset('assets/images/empty-image.png') }}'">
                    </div>
                </div>
                <div class="flex-grow-1 ms-3">
                    <div class="row g-1">
                        <div class="col-6">
                            <h6 class="mb-0">${trajet.initiator}</h6>
                            <p class="text-muted mb-0"><small>${trajet.activityName}</small></p>
                        </div>
                        <div class="col-4 text-end">
                            <h6 class="mb-1">${trajet.date}</h6>
                            <p class="mb-0"><b>Status</b>: <span class="text-${trajet.status.color}">${trajet.status.label}</span></p>
                        </div>
                        <div class=col-2>
                        <a href="${trajet.url}" class="btn btn-sm btn-primary mt-2 text-white">Détails</a>
                        </div>
                    </div>
                </div>
            </div>
        `;

				listGroup.appendChild(listItem);
			});
		}

	</script>
	<script>
        const trajetUrl = "{{ route('dashboard.trajets') }}";

		document.addEventListener('DOMContentLoaded', function () {
			getTrajets('Aller', 1);
			getVehiclesRepartition();
		});

		function getTrajets(type, position) {
			$.get(`${trajetUrl}/${type}`)
				.then(trajets => {
					const tabPane = document.getElementById(`trajet-stats-tab-${position}-pane`);
					const loader = document.getElementById(`loader-${position}`);
					const trajetsData = document.getElementById(`trajets-data-${position}`);
					const dataNotFound = document.getElementById(`trajet-data-not-found-${position}`);
					
					if (tabPane) {
						tabPane.classList.add('fade');
						tabPane.classList.add('show');
					}
					if (loader) loader.classList.add('d-none');
					if (trajetsData) trajetsData.classList.remove('d-none');

					if (trajets[0].length === 0) {
						if (dataNotFound) dataNotFound.classList.remove('d-none');
					} else {
						if (dataNotFound) dataNotFound.classList.add('d-none');
						renderTrajets(trajets[0], position);
					}
				})
				.catch(error => {
					console.log('error: ', error);
                    requireNotifyError();
				});
		}

		function getVehiclesRepartition() {
			// Ajouter un timeout pour éviter les chargements infinis
			const timeout = setTimeout(() => {
				hideVehiclesLoader();
				showVehiclesError('Timeout: Le chargement a pris trop de temps');
			}, 10000); // 10 secondes

			$.ajax({
				url: '{{ route('dashboard.vehicles-repartition') }}',
				method: 'GET',
				timeout: 15000, // 15 secondes de timeout
				success: function(vehicles) {
					clearTimeout(timeout);
					hideVehiclesLoader();

					if (!vehicles.success || !vehicles.data) {
						showVehiclesError('Données invalides reçues');
						return;
					}

					const labels = Object.keys(vehicles.data);
					const series = Object.values(vehicles.data);
					const colors = ['#4680FF', '#2CA87F', '#DC2626', '#E58A00'];

					// Vérifier s'il y a des données à afficher
					const totalVehicles = series.reduce((sum, count) => sum + count, 0);
					if (totalVehicles === 0) {
						showVehiclesEmpty();
						return;
					}

					let legendElement = document.getElementById('vehicles-repartition-legend');
					if (legendElement) {
						legendElement.innerHTML = '';
					}
					
					// Debug: Afficher toutes les données reçues
					console.log('Labels reçus:', labels);
					console.log('Series reçues:', series);
					console.log('Données complètes:', vehicles.data);
					
					for (let i = 0; i < series.length; i++) {
						// Temporairement afficher tous les types pour debug
						legendElement.innerHTML += `<div class="col-6">
							<div class="card mb-2 border-2 border-md-0" style="border-color: ${colors[i]};">
								<div class="card-body text-dark">
									<span>${labels[i]}: ${series[i]}</span>
								</div>
							</div>
						</div>`
					}

					// Filtrer les données pour le graphique (enlever les 0)
					const filteredData = [];
					const filteredLabels = [];
					const filteredColors = [];
					
					for (let i = 0; i < series.length; i++) {
						if (series[i] > 0) {
							filteredData.push(series[i]);
							filteredLabels.push(labels[i]);
							filteredColors.push(colors[i]);
						}
					}
					
					console.log('Données filtrées pour graphique:', {
						labels: filteredLabels,
						series: filteredData,
						colors: filteredColors
					});

					let options8 = {
						chart: {
							height: 350,
							type: 'pie'
						},
						labels: filteredLabels,
						series: filteredData,
						colors: filteredColors,
						fill: {
							opacity: [0.4, 0.6, 0.8, 1]
						},
						legend: {
							show: false
						},
						dataLabels: {
							enabled: true,
							dropShadow: {
								enabled: false
							}
						},
						responsive: [
							{
								breakpoint: 575,
								options: {
									chart: {
										height: 250,
									},
									dataLabels: {
										enabled: false,
									}
								}
							}
						]
					};
					(new ApexCharts(document.querySelector('#vehicles-repartition'), options8)).render();
				},
				error: function(xhr, status, error) {
					clearTimeout(timeout);
					hideVehiclesLoader();
					
					let errorMessage = 'Erreur de connexion';
					if (status === 'timeout') {
						errorMessage = 'Timeout: Le serveur met trop de temps à répondre';
					} else if (xhr.status === 404) {
						errorMessage = 'Route non trouvée';
					} else if (xhr.status === 500) {
						errorMessage = 'Erreur serveur interne';
					}
					
					showVehiclesError(errorMessage);
					console.error('Erreur vehicles-repartition:', error, xhr);
				}
			});
		}

		function hideVehiclesLoader() {
			const loader = document.getElementById('vehicles-repartition-loader');
			if (loader) {
				loader.classList.add('d-none');
			}
		}

		function showVehiclesError(message) {
			const container = document.getElementById('vehicles-repartition');
			if (container) {
				container.innerHTML = `
					<div class="text-center py-4">
						<i class="ti ti-exclamation-triangle text-warning" style="font-size: 48px;"></i>
						<p class="text-muted mt-2">${message}</p>
						<button class="btn btn-sm btn-outline-primary" onclick="getVehiclesRepartition()">
							<i class="ti ti-refresh"></i> Réessayer
						</button>
					</div>
				`;
			}
		}

		function showVehiclesEmpty() {
			const container = document.getElementById('vehicles-repartition');
			if (container) {
				container.innerHTML = `
					<div class="text-center py-4">
						<i class="ti ti-car-off text-muted" style="font-size: 48px;"></i>
						<p class="text-muted mt-2">Aucun véhicule validé trouvé</p>
					</div>
				`;
			}
		}
	</script>
	<script>
		document.addEventListener('DOMContentLoaded', function () {
			setTimeout(function () {
				// Hide the loader
				const loader = document.getElementById('loader');
				if (loader) loader.classList.add('d-none');
				// Show the data
				const vehiclesData = document.getElementById('vehicles-data');
				if (vehiclesData) vehiclesData.classList.remove('d-none');
			}, 2000);
		});
	</script>
@endsection


