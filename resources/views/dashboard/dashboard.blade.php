@extends('base', [
    'title' => __("Tableau de bord"),
    'page_name' => __("Tableau de bord"),
    'breadcrumbs' => [__('Tableau de bord')]
])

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
                             style="width: {{ $completedPercent }}%" 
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
		const trajetUrl = '{{ route('dashboard.trajets') }}';

		document.addEventListener('DOMContentLoaded', function () {
			getTrajets('Aller', 1);
			getVehiclesRepartition();
		});

		function getTrajets(type, position) {
			$.get(`${trajetUrl}/${type}`)
				.then(trajets => {
					document.getElementById(`trajet-stats-tab-${position}-pane`).classList.add('fade');
					document.getElementById(`trajet-stats-tab-${position}-pane`).classList.add('show');
					document.getElementById(`loader-${position}`).classList.add('d-none');
					document.getElementById(`trajets-data-${position}`).classList.remove('d-none');

					if (trajets[0].length === 0) {
						document.getElementById(`trajet-data-not-found-${position}`).classList.remove('d-none');
					} else {
						document.getElementById(`trajet-data-not-found-${position}`).classList.add('d-none');
						renderTrajets(trajets[0], position);
					}
				})
				.catch(error => {
					console.log('error: ', error);
					notify('{{ __('Oups!') }}', '{{ __("Désolé, une erreur inattendue est survenue") }}', 'danger', '{{ asset("assets/images/notification/danger.png") }}')
				});
		}

		function getVehiclesRepartition() {
			$.get('{{ route('dashboard.vehicles-repartition') }}')
				.then(vehicles => {

					document.getElementById('vehicles-repartition-loader').classList.add('d-none');

					const labels = Object.keys(vehicles.data);
					const series = Object.values(vehicles.data);
					const colors = ['#4680FF', '#2CA87F', '#DC2626', '#E58A00'];

					let legendElement = document.getElementById('vehicles-repartition-legend');
					legendElement.innerHTML = '';
					for (let i = 0; i < series.length; i++) {
						legendElement.innerHTML += `<div class="col-6">
							<div class="card mb-2 border-2 border-md-0" style="border-color: ${colors[i]};">
								<div class="card-body text-dark">
									<span>${labels[i]}: ${series[i]}</span>
								</div>
							</div>
						</div>`
					}

					let options8 = {
						chart: {
							height: 350,
							type: 'pie'
						},
						labels: labels,
						series: series,
						colors: colors,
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

				})
				.catch(error => {
					console.log('error: ', error);
					notify('{{ __('Oups!') }}', '{{ __("Désolé, une erreur inattendue est survenue") }}', 'danger', '{{ asset("assets/images/notification/danger.png") }}')
				});
		}
	</script>
	<script>
		document.addEventListener('DOMContentLoaded', function () {
			setTimeout(function () {
				// Hide the loader
				document.getElementById('loader').classList.add('d-none');
				// Show the data
				document.getElementById('vehicles-data').classList.remove('d-none');
			}, 2000);
		});
	</script>
@endsection


