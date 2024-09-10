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

						<h5>@lang("À propos des passagers") ({{ $trajet->accepted_reservations_count }})</h5>
						<hr>
						@forelse($passagersAcceptes as $reservation)
							@php($appliquant = $reservation->appliquant)
							<div class="form-control">
								<ul>
									<li class="mb-2"><b>{{ __('Nom & prénoms')}}</b> : <b>{{$appliquant->getFullName()}}</b>
										<x-blank-link :route="route('app-users.show', $appliquant)"/>
									</li>
									<li class="mb-2"><b>{{ __('Nombre de places demandées')}}</b> : {{ $appliquant->asked_places }}</li>
									<li class="mb-2"><b>{{ __('Status')}}</b> : {{ $reservation->status->translated() }}</li>
									<li class="mb-2"><b>{{ __('Date et heure de demande')}}</b>
										: {{ formatDateTimeBasedOnLocale($reservation->created_at, join: true) }}</li>
									@if($reservation->status !== DemandeStatutEnum::PENDING)
										<li class="mb-2"><b>{{ __('Date et heure de validation')}}</b> :
											{{ formatDateTimeBasedOnLocale($reservation->updated_at, join: true) }}
										</li>
									@endif
								</ul>
							</div>
						@empty
						@endforelse
						{{--<div class="sticky-md-top product-sticky">
							<div id="carouselExampleCaptions" class="carousel slide ecomm-prod-slider" data-bs-ride="carousel">
								<div class="carousel-inner bg-light rounded position-relative">
									<div class="card-body position-absolute end-0 top-0">
									</div>
									<div class="carousel-item active">
										<img src="{{ Storage::url($trajet->vehicle->getImage()->image_path) }}" class="d-block w-100"
												 alt="Product images"/>
									</div>
								</div>
							</div>
						</div>--}}
					</div>
					<div class="col-md-6">
						<h5 class="my-3">{{ __("Détails du trajet")  }}</h5>
						<div class="form-control">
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

						<h5 class="mt-4 mb-3 f-w-500">{{ __("Infos du conducteur")}}</h5>
						<ul>
							<li class="mb-2">{{__('Nom')}} : {{$trajet->initiator->getFullName()}}&nbsp;
								<a href="{{ route('app-users.show', $trajet->vehicle->user) }}">
									<i class="ph-duotone ph-arrow-square-out"></i>
								</a>
							</li>
						</ul>

						<h5 class="mt-4 mb-3 f-w-500">{{ __("Infos des passagers")}}</h5>

						<ul>
							@foreach ($passagersAcceptes as $key =>$participant)
								<li class="mb-2">
									{{ __('Nom ')}}: {{ $participant->appliquant->getFullName() }}
								</li>
							@endforeach
						</ul>
					</div>
				</div>
			</div>
		</div>
	</div>
@endsection

@section('script')
	<script>
		try {
			const latitude = {{ $trajet->getLatitude() }};
			const longitude = {{ $trajet->getLongitude() }};

			let map = L.map('map').setView([latitude, longitude], 13);

			L.tileLayer('https://{s}.tile.openstreetmap.org/{z}/{x}/{y}.png', {
				maxZoom: 19,
				attribution: '© OpenStreetMap'
			}).addTo(map);

			L.marker([latitude, longitude], {
				icon: L.icon({
					iconUrl: '{{ asset('assets/images/location-icon.png') }}',
					iconSize: [50, 50],
					iconAnchor: [22, 50],
					popupAnchor: [-3, -50]
				})
			}).addTo(map)
				.bindPopup('@lang("Lieu de départ")')
				.openPopup();

			@php($location = $trajet->activity->location)

			L.marker([{{$location->getLatitude()}}, {{$location->getLongitude()}}]).addTo(map)
				.bindPopup('{{ $location->name }}')
				.openPopup();

		} catch (e) {
			let errorMessage = '@lang("Une erreur est survenue lors du chargement de la carte")';
			notify('Oups', errorMessage, 'danger', '{{asset("assets/images/notification/danger.png")}}', 0);
		}
	</script>

@endsection

@section('style')
	<link rel="stylesheet" href="https://unpkg.com/leaflet@1.9.3/dist/leaflet.css"/>
	<script src="https://unpkg.com/leaflet@1.9.3/dist/leaflet.js"></script>
@endsection
