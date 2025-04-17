@extends('base', [
	'title' => __("Détails d'une Famille d'Impact"),
	'page_name' => __("Détails d'une Famille d'Impact"),
	'breadcrumbs' => [
		__('Activités') => [
			'url' => route('impact-families.index'),
			'text' => __("Familles d'Impact")
		],
		$impactFamily->name,
		__('Détails')
	]
])

@section('content')
  <div class="card">
    <div class="card-header text-end">
      <a href="{{ route('impact-families.edit', $impactFamily) }}" class="btn btn-primary">
        @lang("Modifier")
      </a>

      <button class="btn btn-danger" onclick="showDeleteModal('{{ route('impact-families.destroy', $impactFamily) }}')">
        @lang("Supprimer")
      </button>
    </div>
    <div class="card-body row">
      <div class="form-group col-md-4">
        <x-forms.label :content="__('Nom de la famille d\'impact')" for="name" required="0"/>
        <input class="form-control" id="name" value="{{ $impactFamily->name }}" readonly>
      </div>

			<div class="form-group col-md-4">
				<x-forms.label :content="__('Code de la famille d\'impact')" for="code" required="0"/>
				<input class="form-control" id="code" value="{{ $impactFamily->code ?? "--" }}" readonly>
			</div>

			<div class="form-group col-md-4">
				<x-forms.label :content="__('Reponsable de la famille d\'impact')" for="mail" required="0"/>
				<input class="form-control" id="mail" value="{{ $impactFamily->leader->getFullName() }}" readonly>
			</div>

      <div class="form-group col-md-4">
        <x-forms.label :content="__('Nom de l\'hôte de la famille d\'impact')" for="responsable" required="0"/>
        <input class="form-control" id="responsable" value="{{ ($impactFamily->host_name) }}" readonly>
      </div>

			<div class="form-group col-md-4">
				<x-forms.label :content="__('Contact de l\'hôte de la famille d\'impact')" for="phone" required="0"/>
				<input class="form-control" id="phone" value="{{ $impactFamily->host_phone ?? "--" }}" readonly>
			</div>

			<div class="form-group col-md-4">
				<x-forms.label :content="__('mail de l\'hôte de la famille d\'impact')" for="mail" required="0"/>
				<input class="form-control" id="mail" value="{{ $impactFamily->host_email ?? "--" }}" readonly>
			</div>

			@if($impactFamily->)

			<div class="table-responsive">
				<table class="table">
					<thead>
					<tr>
						<th>#</th>
						<th>First Name</th>
						<th>Last Name</th>
						<th>Username</th>
					</tr>
					</thead>
					<tbody>
					<tr>
						<td>1</td>
						<td>Mark</td>
						<td>Otto</td>
						<td>@mdo</td>
					</tr>
					<tr>
						<td>2</td>
						<td>Jacob</td>
						<td>Thornton</td>
						<td>@fat</td>
					</tr>
					<tr>
						<td>3</td>
						<td>Larry</td>
						<td>the Bird</td>
						<td>@twitter</td>
					</tr>
					</tbody>
				</table>
			</div>

      <h5>@lang("Liste des membres")</h5>
      <hr>
      <div class="accordion accordion-flush mt-3" id="activities-accordion">
        <div class="accordion-item">
          <h2 class="accordion-header" id="flush-heading--admins">
            <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse"
                    data-bs-target="#flush-collapse--admins" aria-expanded="false"
                    aria-controls="flush-collapse--admins">
              {{__("Stars")}}
            </button>
          </h2>
          <div id="flush-collapse--admins" class="accordion-collapse collapse"
               aria-labelledby="flush-heading---admins"
               data-bs-parent="#activities-accordion">
            <div class="table-responsive table-hover">
              <table class="table mb-0">
                <thead hidden="">
                <tr>
                  <th>MEMBER</th>
                  <th class="text-end">STATUS</th>
                  <th></th>
                </tr>
                </thead>
                <tbody>
                @forelse($impactFamily->adminMembers as $member)
                  <tr>
                    <td>
                      <div class="row">
                        <div class="col">
                          <h5 class="mb-0">{{$member->getFullName()}}</h5>
                          <p class="text-muted f-12 mb-0">{{ $member->email }}</p>
                        </div>
                      </div>
                    </td>
                    <td class="text-end">
                      <a href="{{ route('stars.show', $member) }}" class="avtar avtar-s btn-link-secondary">
                        <i class="ti ti-external-link f-18"></i>
                      </a>
                    </td>
                  </tr>
                @empty
                  <div class="mt-3">
										<x-empty-list :content="__('Aucun STAR(e) ne se revendique de cette famille d\'impact')"/>
									</div>
                @endforelse
                </tbody>
              </table>
            </div>
          </div>
        </div>
        <div class="accordion-item">
          <h2 class="accordion-header" id="flush-heading-app-users">
            <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse"
                    data-bs-target="#flush-collapse-app-users" aria-expanded="false"
                    aria-controls="flush-collapse-app-users">
              {{__("Utilisateurs de l'application mobile")}}
            </button>
          </h2>
          <div id="flush-collapse-app-users" class="accordion-collapse collapse"
               aria-labelledby="flush-heading--app-users"
               data-bs-parent="#activities-accordion">
            <div class="table-responsive table-hover">
              <table class="table mb-0">
                <thead hidden="">
                <tr>
                  <th>MEMBER</th>
                  <th class="text-end">STATUS</th>
                  <th></th>
                </tr>
                </thead>
                <tbody>
                @forelse($impactFamily->userMembers as $member)
                  <tr>
                    <td>
                      <div class="row">
                        <div class="col">
                          <h5 class="mb-0">{{$member->getFullName()}}</h5>
                          <p class="text-muted f-12 mb-0">{{ $member->email }}</p>
                        </div>
                      </div>
                    </td>
                    <td class="text-end">
                      <a href="{{ route('app-users.show', $member) }}" class="avtar avtar-s btn-link-secondary">
                        <i class="ti ti-external-link f-18"></i>
                      </a>
                    </td>
                  </tr>
                @empty
                  <div class="mt-3">
										<x-empty-list :content="__('Aucun utilisateur ne se revendique de cette famille d\'impact')"/>
									</div>
                @endforelse
								</tbody>
							</table>
						</div>
					</div>
				</div>
			</div>
			<label class="form-label mt-3">@lang("Lieu de rencontre de la Famille d'Impact"): {{ $impactFamily->location?->name }}</label>
			<div id="map" style="height: 300px;" class="rounded mt-3"></div>

		</div>
	</div>

@endsection

@section('script')
	<script>
		try {
			const latitude = {{ $impactFamily->location->getLatitude() }};
			const longitude = {{ $impactFamily->location->getLongitude() }};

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
				.bindPopup('{{ $impactFamily->location->name }}')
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
