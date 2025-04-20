@extends('base', [
	'title' => __("Tableau de borde"),
	'page_name' => __("Tableau de bord"),
	'breadcrumbs' => [__('Tableau de bord')]
])

@section('content')
	{{--	<div class="row col-12 ">--}}
	<div class="row">
		@include('dashboard._trajets')
		@include('dashboard._vehicles')
	</div>
	{{--	</div>--}}
@endsection


@section('script')
	<script>
		function renderTrajets(trajets, position) {
			// return;
			const listGroup = document.querySelector(`#trajets-list-${position}`);
			listGroup.innerHTML = ''; // Clear existing list items

			trajets.forEach(trajet => {
			console.log("Trajet: ", trajet)
				const listItem = document.createElement('li');
				listItem.classList.add('list-group-item');

				listItem.innerHTML = `
            <div class="d-flex align-items-center">
                <div class="flex-shrink-0">
                    <div class="avtar avtar-s border" data-bs-toggle="tooltip" data-bs-title="143 Posts" style="object-fit: cover">
                        <img style="width: inherit; height: inherit" alt="${trajet.image}"
                             src="${trajet.image}">
                    </div>
                </div>
                <div class="flex-grow-1 ms-3">
                    <div class="row g-1">
                        <div class="col-6">
                            <h6 class="mb-0">${trajet.initiator}</h6>
                            <p class="text-muted mb-0"><small>${trajet.activityName}</small></p>
                        </div>
                        <div class="col-6 text-end">
                            <h6 class="mb-1">${trajet.date}</h6>
                            <p class="text-success mb-0">Demandes: ${trajet.reservations}</p>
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
		});

		function getTrajets(type, position) {
			$.get(`${trajetUrl}/${type}`)
				.then(trajets => {
					document.getElementById(`trajet-stats-tab-${position}-pane`).classList.add('fade');
					document.getElementById(`trajet-stats-tab-${position}-pane`).classList.add('show');
					document.getElementById(`loader-${position}`).classList.add('d-none');
					document.getElementById(`trajets-data-${position}`).classList.remove('d-none');

					if(trajets[0].length === 0) {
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


