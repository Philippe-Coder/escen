@php use App\Enums\DemandeStatutEnum; @endphp
@extends('base', [
	'title' => __('Détail du trajet'),
	'page_name' => __('Détail du trajet'),
	'breadcrumbs' => [
		[
			'text' => __('Trajets'),
			'url' => route('trips.index')
		],
		__('Liste')
	]
])

@section('content')
	<div class="col-sm-12">
		<div class="card">
			<div class="card-body">
				<div class="row">
					<div class="col-md-6">
						<h4 class="mb-3">@lang('Lieu de départ')</h4>
						<div id="map" style="height: 300px;" class="rounded mb-3"></div>

						<h5 class="mt-4 mb-3 f-w-500">{{__("A propos de l'activité")}}</h5>
						<div class="form-control">
							<ul>
								<li class="mb-2">{{ __('Nom')}} : {{$trajet->activity->name}}
									<x-blank-link :route="route('activities.show', $trajet->activity)"/>
								</li>
								<li class="mb-2">{{ __('Date')}} : {{ formatDateBasedOnLocale($trajet->activity->date) }}</li>
								<li>{{ __('Lieu')}} : {{ ($trajet->activity->location->name) }}</li>
							</ul>
						</div>
					</div>
					<div class="col-md-6">
						<h5 class="my-3">{{ __("Détails du trajet")  }}</h5>
						<div class="form-control mb-3">
							<ul>
								<li class="mb-2"><b>{{ __('Initiateur')}}</b> : {{$trajet->initiator->getFullName() }}
									<x-blank-link :route="route('app-users.show', $trajet->initiator)"/>
								</li>
								<li class="mb-2"><b>{{ __('Date et heure de départ')}}</b>
									: {{formatDatetimeBasedOnLocale($trajet->departure_time)}}</li>
								<li class="mb-2"><b>{{ __('Nombre de places proposées')}}</b> : {{ $trajet->places }}</li>
								<li class="mb-2"><b>{{ __('Nombre de passager')}}</b> : {{ $trajet->accepted_reservations_count }}</li>
								<li class="mb-2"><b>{{ __('Marque du véhicule')}}</b> : {{ ($vehicle = $trajet->vehicle)->brand }}
									<x-blank-link :route="route('vehicles.show', $vehicle)"/>
								</li>
								<li class="mb-2"><b>{{ __('Modèle du véhicule')}}</b> : {{ ($vehicle = $trajet->vehicle)->model }}</li>
								<li><b>{{ __('Immatriculation du véhicule')}}</b> : {{ ($vehicle = $trajet->vehicle)->immatriculation }}
								</li>
							</ul>
						</div>
						<h5>@lang("À propos des passagers") ({{ $trajet->accepted_reservations }})</h5>
						<hr>
						@forelse($passagersAcceptes as $reservation)
							@php($appliquant = $reservation->appliquant)
							<div class="form-control mb-3">
								<ul>
									<li class="mb-2"><b>{{ __('Nom & prénoms')}}</b> : <b>{{$appliquant->getFullName()}}</b>
										<x-blank-link :route="route('app-users.show', $appliquant)"/>
									</li>
									<li class="mb-2"><b>{{ __('Nombre de places demandées')}}</b> : {{ $reservation->asked_places }}</li>
									<li class="mb-2"><b>{{ __('Status')}}</b> : {{ $reservation->status->translated() }}</li>
									<li class="mb-2"><b>{{ __('Date et heure de demande')}}</b>
										: {{ formatDateTimeBasedOnLocale($reservation->created_at, join: true) }}</li>
									@if($reservation->status !== DemandeStatutEnum::PENDING)
										<li class="mb-2"><b>{{ __('Date et heure de validation')}}</b> :
											{{ formatDateTimeBasedOnLocale($reservation->updated_at, join: true) }}
										</li>
									@endif
									<li><b>@lang('Note reçue')</b> : <x-star-component :count="$reservation->appliquant_rate"/></li>
									<li><b>@lang('Commentaire reçu')</b> : {{ $reservation->appliquant_comment ?? '-' }}</li>
									<li><b>@lang('Note donnée')</b> : <x-star-component :count="$reservation->initiator_rate"/></li>
									<li><b>@lang('Commentaire laissé')</b> : {{ $reservation->initiator_comment ?? '-' }}</li>
								</ul>
							</div>
						@empty
						@endforelse

					</div>
				</div>
			</div>
		</div>
	</div>
@endsection

@section('script')
    <script>
        // Passer la clé API Google Maps au JavaScript
        window.googleMapsApiKey = '{{ config('services.google.maps.key') }}';
        
        // Données du trajet pour la carte
        window.tripData = {
            start_lat: {{ $trajet->location ? $trajet->location->getLatitude() : 0 }},
            start_lng: {{ $trajet->location ? $trajet->location->getLongitude() : 0 }},
            end_lat: {{ ($trajet->activity && $trajet->activity->location) ? $trajet->activity->location->getLatitude() : 0 }},
            end_lng: {{ ($trajet->activity && $trajet->activity->location) ? $trajet->activity->location->getLongitude() : 0 }},
            @if(!is_null($trajet->driver_latitude) && !is_null($trajet->driver_longitude))
            driver_position: {
                lat: {{ $trajet->driver_latitude }},
                lng: {{ $trajet->driver_longitude }}
            }
            @endif
        };
        
        // Initialiser le suivi en temps réel
        function startRealTimeTracking() {
            // Utiliser Echo ou WebSockets pour les mises à jour en temps réel
            // Exemple avec Echo (Laravel WebSockets)
            if (typeof Echo !== 'undefined') {
                Echo.private(`trip.{{ $trajet->id }}`)
                    .listen('DriverLocationUpdated', (e) => {
                        if (window.driverMarker) {
                            window.driverMarker.setPosition({
                                lat: parseFloat(e.position.lat),
                                lng: parseFloat(e.position.lng)
                            });
                        }
                    });
            }
        }
        
        // Démarrer le suivi lorsque la page est chargée
        document.addEventListener('DOMContentLoaded', function() {
            startRealTimeTracking();
        });
    </script>
@endsection

@section('style')
    <style>
        #map {
            height: 400px;
            width: 100%;
            border-radius: 8px;
            box-shadow: 0 2px 4px rgba(0,0,0,0.1);
        }
        .gm-style-iw {
            padding: 10px;
        }
        .gm-style-iw h3 {
            margin-top: 0;
            color: #1a365d;
        }
        .trip-info {
            background: #f8f9fa;
            padding: 15px;
            border-radius: 8px;
            margin-bottom: 20px;
        }
    </style>
@endsection

@push('scripts')
    <script src="{{ asset('js/google-maps.js') }}"></script>
@endpush
