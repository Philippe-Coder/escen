@extends('base', [
	'title' => __("Détails d'une activité"),
	'page_name' => __("Détails d'une activité"),
	'breadcrumbs' => [
		__('Activités') => [
			'url' => route('activities.index'),
			'text' => __('Activités')
		],
		$activity->name,
		__('Détails')
	]
])

@section('content')

	<div class="card">
		<div class="card-header text-end">
			<a href="{{ route('activities.edit', $activity) }}" class="btn btn-primary">
				{{__('Modifier')}}
			</a>

			<button class="btn btn-danger" onclick="showDeleteModal('{{ route('activities.destroy', $activity  ) }}')">
				{{__('Supprimer')}}
			</button>
		</div>

		<div class="card-body">
			<div class="form-group">
				<x-forms.label :content="__('Nom de l\'activité')" for="name" required="0"/>
				<input class="form-control" name="name" id="name" placeholder="{{ __('ICC LOMÉ') }}"
							 value="{{ ( $activity->name) }}" readonly>
				<x-forms.error key="name"/>
			</div>

			<div class="form-group">
				<x-forms.label :content="__('Description l\'activité')" for="content" required="0"/>
				<textarea class="form-control" name="content" id="content" placeholder="{{ __('') }}"
									readonly>{{( $activity->content)}}</textarea>
				<x-forms.error key="content"/>
			</div>

			<div class="form-group">
				<x-forms.label :content="__('Lieu de tenu l\'activité')" for="location" required="0"/>
				<input class="form-control" name="location" id="location" placeholder="{{ __('') }}"
							 value="{{ ( $activity->location->name) }}" readonly>
				<x-forms.error key="location"/>
			</div>

			<div class="form-group">
				<x-forms.label :content="__('Date et heure de tenu l\'activité')" for="location" required="0"/>
				<input class="form-control" name="location" id="location" placeholder="{{ __('') }}"
							 value="{{ ( $activity->date->translatedFormat('dS M Y Ha:i')) }}" readonly>
				<x-forms.error key="location"/>
			</div>

			<div class="form-group">
				<x-forms.label :content="__('localisation GOOGLE MAP du lieu de tenu de l\'activité')" for="maps_location"
											 required="0"/>
				<input class="form-control" name="maps_location" id="maps_location" placeholder="{{ __('https://...') }}"
							 value="{{ ($activity->maps_location) }}" readonly>
				<x-forms.error key="maps_location"/>
			</div>

			<div class="form-group">
				<x-forms.label :content="__('Lien Youtube de l\'activité')" for="youtube"/>
				<input class="form-control" name="youtube" id="youtube" placeholder="{{ __('') }}"
							 value="{{ ($activity->youtube) }}" readonly>
				<x-forms.error key="youtube"/>
			</div>

			<div class="form-group">
				<x-forms.label :content="__('Lien Facebook de l\'activité')" for="facebook"/>
				<input class="form-control" name="facebook" id="facebook" placeholder="{{ __('') }}"
							 value="{{ ($activity->facebook) }}" readonly>
				<x-forms.error key="facebook"/>
			</div>

			<div class="form-group">
				<x-forms.label :content="__('Lien Instagram de l\'activité')" for="instagram"/>
				<input class="form-control" name="instagram" id="instagram" placeholder="{{ __('') }}"
							 value="{{ ($activity->instagram) }}" readonly>
				<x-forms.error key="instagram"/>
			</div>

			<div id="map" style="height: 300px;" class="rounded"></div>


		</div>
		<div class="card-footer text-end">
			<a href="{{ route('activities.edit', $activity) }}" class="btn btn-primary">
				{{__('Modifier')}}
			</a>

			<button class="btn btn-danger" onclick="showDeleteModal('{{ route('activities.destroy', $activity  ) }}')">
				{{__('Supprimer')}}
			</button>
		</div>
	</div>
@endsection

@section('script')
	<script>
		const latitude = {{ str($activity->maps_location)->before(', ') }};
		const longitude = {{ str($activity->maps_location)->after(' ') }};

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
			.bindPopup('{{ $activity->location->name }}')
			.openPopup();
	</script>

@endsection

@section('style')
	<link rel="stylesheet" href="https://unpkg.com/leaflet@1.9.3/dist/leaflet.css"/>
	<script src="https://unpkg.com/leaflet@1.9.3/dist/leaflet.js"></script>
@endsection

