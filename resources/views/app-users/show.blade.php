@extends('base', [
	'title' => __("Profil d'un utilisateur"),

	'page_name' => $user->getFullName(),
	'breadcrumbs' => [
		[
			'text' => __('Liste des utilisateurs'),
			'url' => route('app-users.index')
		],
		$user->getFullName(),
		__('Profil')
	]
])

@section('content')
	<div class="card">
		<div class="card-body py-0">
			<ul class="nav nav-tabs profile-tabs" id="myTab" role="tablist">
				<li class="nav-item">
					<a class="nav-link active" id="profile-tab-1" data-bs-toggle="tab" href="#profile-1" role="tab"
						 aria-selected="true">
						<i class="ti ti-user me-2"></i>{{__("Profile")}}
					</a>
				</li>
				<li class="nav-item">
					<a class="nav-link" id="profile-tab-2" data-bs-toggle="tab" href="#profile-2" role="tab"
						 aria-selected="true">
						<i class="ti ti-file-text me-2"></i>{{__("Trajets proposés")}}
					</a>
				</li>
				<li class="nav-item">
					<a class="nav-link" id="profile-tab-3" data-bs-toggle="tab" href="#profile-3" role="tab"
						 aria-selected="true">
						<i class="ti ti-id me-2"></i>{{__("Réservations effectuées")}}
					</a>
				</li>
				<li class="nav-item">
					<a class="nav-link" id="profile-tab-4" data-bs-toggle="tab" href="#profile-4" role="tab"
						 aria-selected="true">
						<i class="ti ti-id me-2"></i>{{__("Garage")}}
					</a>
				</li>
			</ul>
		</div>
	</div>
	<div class="tab-content">
		@include('app-users._profile-tab')
		@include('app-users._trips-tab')
		@include('app-users._reservations-tab')
		@include('app-users._vehicles-tab')
	</div>
	@include('partials._light-box-modal')
@endsection

@section('content')
	<script>
		var lightboxModal = new bootstrap.Modal(document.getElementById('lightboxModal'));
		console.log('ici');
		var elem = document.querySelectorAll('[data-lightbox]');
		for (var j = 0; j < elem.length; j++) {
			elem[j].addEventListener('click', function () {
				var images_path = event.target;
				if (images_path.tagName == 'DIV') {
					images_path = images_path.parentNode;
				}
				if (images_path.tagName == 'I') {
					images_path = images_path.parentNode.parentNode;
				}
				var recipient = images_path.getAttribute('data-lightbox');
				var image = document.querySelector('.modal-image');
				image.setAttribute('src', recipient);
				lightboxModal.show();
			});
		}
	</script>
@endsection
