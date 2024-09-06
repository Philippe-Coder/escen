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
				<x-forms.label :content="__('Date et heure de tenu l\'activité')" for="date" required="0"/>
				<input class="form-control" name="date" id="date" placeholder="{{ __('') }}"
							 value="{{ ( $activity->date->translatedFormat('dS M Y Ha:i')) }}" readonly>
				<x-forms.error key="date"/>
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

			<svg xmlns="http://www.w3.org/2000/svg" style="display: none">
				<symbol id="check-circle-fill" fill="currentColor" viewBox="0 0 16 16">
					<path
						d="M16 8A8 8 0 1 1 0 8a8 8 0 0 1 16 0zm-3.97-3.03a.75.75 0 0 0-1.08.022L7.477 9.417 5.384 7.323a.75.75 0 0 0-1.06 1.06L6.97 11.03a.75.75 0 0 0 1.079-.02l3.992-4.99a.75.75 0 0 0-.01-1.05z"></path>
				</symbol>
				<symbol id="info-fill" fill="currentColor" viewBox="0 0 16 16">
					<path
						d="M8 16A8 8 0 1 0 8 0a8 8 0 0 0 0 16zm.93-9.412-1 4.705c-.07.34.029.533.304.533.194 0 .487-.07.686-.246l-.088.416c-.287.346-.92.598-1.465.598-.703 0-1.002-.422-.808-1.319l.738-3.468c.064-.293.006-.399-.287-.47l-.451-.081.082-.381 2.29-.287zM8 5.5a1 1 0 1 1 0-2 1 1 0 0 1 0 2z"></path>
				</symbol>
				<symbol id="exclamation-triangle-fill" fill="currentColor" viewBox="0 0 16 16">
					<path
						d="M8.982 1.566a1.13 1.13 0 0 0-1.96 0L.165 13.233c-.457.778.091 1.767.98 1.767h13.713c.889 0 1.438-.99.98-1.767L8.982 1.566zM8 5c.535 0 .954.462.9.995l-.35 3.507a.552.552 0 0 1-1.1 0L7.1 5.995A.905.905 0 0 1 8 5zm.002 6a1 1 0 1 1 0 2 1 1 0 0 1 0-2z"></path>
				</symbol>
			</svg>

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
		try {
			const latitude = {{ $activity->location->getLatitude() }};
			const longitude = {{ $activity->location->getLatitude() }};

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

