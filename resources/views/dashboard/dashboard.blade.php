@extends('base', [
	'title' => __("Tableau de bord"),
	'page_name' => __("Tableau de bord"),
	'breadcrumbs' => [__('Tableau de bord')]
])

@section('content')
	<div class="row">
		<div class="col-md-6 d-block">
			@include('dashboard._trajets')
			@include('dashboard._vehicles-repartition')
		</div>
		<div class="col-md-6 d-block">
			@include('dashboard._vehicles')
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


