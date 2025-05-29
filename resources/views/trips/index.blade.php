@extends('base', [
	'title' => __('Liste des propositions de trajets'),
	'page_name' => __('Liste des propositions de trajets'),
	'breadcrumbs' => [
		__('Trajets'),
		__('Liste')
	]
])

@section('content')
	@include('partials._search', ['searchRoute' => route('trips.search'), 'start' => $start, 'end' => $end])
	@if($trajets->isEmpty())
		<x-empty-list/>
	@else
		<div class="card">
			<div class="card-header d-flex justify-content-between align-items-center">
				<div>
					<ul class="nav nav-pills nav-files mb-0" id="pills-tab" role="tablist">
						<li class="nav-item" role="presentation">
							<button type="button" class="nav-link active" id="pills-home-tab" data-bs-toggle="pill"
											data-bs-target="#pills-home"
											role="tab" aria-controls="pills-home" aria-selected="true">
								<i class="ti ti-layout-grid"></i>
							</button>
						</li>
						<li class="nav-item" role="presentation">
							<button type="button" class="nav-link" id="pills-profile-tab" data-bs-toggle="pill"
											data-bs-target="#pills-profile"
											role="tab" aria-controls="pills-profile" aria-selected="false" tabindex="-1">
								<i class="ti ti-layout-list"></i>
							</button>
						</li>
					</ul>
				</div>
				<input type="search" class="form-control" id="search" style="width: 250px;">
			</div>
			<div class="card-body">
				<div class="tab-content" id="pills-tabContent">
					@include('trips._mosaic')
					@include('trips._list')
				</div>
			</div>
		</div>
		<div class="d-flex justify-content-center mt-4">
			{{ $trajets->links() }}
		</div>
	@endif
@endsection

@section('script')
	@include('partials._dt-scripts')
	<script>
		document.addEventListener('DOMContentLoaded', function() {
			// Initialisation de DataTable
			const dataTable = new DataTable('#myTable', {
				layout: {
					bottomStart: {
						paging: {
							type: 'simple'
						}
					}
				},
				searching: false // On désactive la recherche intégrée pour utiliser la nôtre
			});

			// Gestion de la recherche personnalisée
			const searchInput = document.getElementById('search');
			
			searchInput.addEventListener('input', function() {
				const searchTerm = this.value.toLowerCase();
				const rows = document.querySelectorAll('#myTable tbody tr');

				rows.forEach(row => {
					const rowText = row.textContent.toLowerCase();
					if (rowText.includes(searchTerm)) {
						row.style.display = '';
					} else {
						row.style.display = 'none';
					}
				});

				// Mise à jour de la pagination si nécessaire
				if (dataTable) {
					dataTable.draw();
				}
			});

			// Réinitialisation de la recherche si l'utilisateur efface le champ
			searchInput.addEventListener('search', function() {
				if (this.value === '') {
					const rows = document.querySelectorAll('#myTable tbody tr');
					rows.forEach(row => row.style.display = '');
					if (dataTable) {
						dataTable.draw();
					}
				}
			});
		});
	</script>
@endsection

@section('style')
	<link rel="stylesheet" href="{{ asset('assets/css/plugins/dataTables.bootstrap5.min.css') }}">
@endsection
