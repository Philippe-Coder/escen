@extends('base', [
	'title' => __("Détails d'un utilisateur"),
	'page_name' => __("Détails d'un utilisateur"),
	'breadcrumbs' => [
        __("Utilisateurs") => [
			'text' => __('Utilisateurs'),
			'url' => route('users.verified')
    ],
		__('Détails')
	]
])

@section('content')
	<div class="col-12">
		<div class="row">
			@include('dashboard._trajets')
			@include('dashboard._vehicles')
		</div>
	</div>
@endsection


@section('script')
 <script>
	function renderTrajets(trajets) {
    const listGroup = document.querySelector('.list-group');
    listGroup.innerHTML = ''; // Clear existing list items

    trajets.forEach(trajet => {
        const listItem = document.createElement('li');
        listItem.classList.add('list-group-item');

        listItem.innerHTML = `
            <div class="d-flex align-items-center">
                <div class="flex-shrink-0">
                    <div class="avtar avtar-s border" data-bs-toggle="tooltip" data-bs-title="143 Posts" style="object-fit: cover">
                        <img style="width: inherit; height: inherit"
                             src="${trajet.activity.images[0].image_path}">
                    </div>
                </div>
                <div class="flex-grow-1 ms-3">
                    <div class="row g-1">
                        <div class="col-6">
                            <h6 class="mb-0">${trajet.initiator.fullName}</h6>
                            <p class="text-muted mb-0"><small>${trajet.activity.name}</small></p>
                        </div>
                        <div class="col-6 text-end">
                            <h6 class="mb-1">${formatDateBasedOnLocale(trajet.created_at, 'dS M Y')}</h6>
                            <p class="text-success mb-0">Demandes: ${trajet.reservations.length}</p>
                        </div>
                    </div>
                </div>
            </div>
        `;

        listGroup.appendChild(listItem);
    });
}

// Fonction pour formater la date (exemple simple)
function formatDateBasedOnLocale(dateString, format) {
    const options = { year: 'numeric', month: 'short', day: 'numeric' };
    return new Date(dateString).toLocaleDateString(undefined, options);
}

 </script>
 <script>
	document.addEventListener('DOMContentLoaded', function() {
		setTimeout(function() {
			// Hide the loader
			document.getElementById('loader').classList.add('d-none');
			// Show the data
			document.getElementById('trajets-data').classList.remove('d-none');
		}, 2000);
	});
</script>
<script>
    document.addEventListener('DOMContentLoaded', function() {
        setTimeout(function() {
            // Hide the loader
            document.getElementById('loader').classList.add('d-none');
            // Show the data
            document.getElementById('vehicles-data').classList.remove('d-none');
        }, 2000);
    });
</script>
 @endsection


