@php use App\Enums\PaperValidationStatutEnum;use Illuminate\Support\Facades\Storage; @endphp
@extends('base', [
	'title' => __('Validation des véhicules'),
	'page_name' => __('Validation des véhicules'),
	'breadcrumbs' => [
		__('Validation des véhicules'),
	  __('Valider')
  ],
])

@section('content')
	<form action="{{ route('vehicles.store-all-papers-validation', $vehicle) }}" method="post" id="decision-form">
		@csrf @method('patch')
		<input type="hidden" name="decision" id="decision">

		<div class="row">
			<div class="col-lg-4 col-xxl-4">
				<div class="card">
					<div class="card-body position-relative">
						<div class="text-center mt-3">
							<div class="chat-avtar d-inline-flex mx-auto">
								<img class="rounded-circle img-fluid wid-70"
										 src="{{ Storage::url($vehicle->user->getProfilePicture()) }}"
										 alt="{{$vehicle->user->getProfilePicture()}} image"
										 onerror="this.src = '{{ Storage::url("user_profiles/default.png") }}'">
							</div>
							<h5 class="mb-0">
								{{ $vehicle->user->getFullName() }}
								<x-blank-link :route="route('app-users.show', $vehicle->user)"/>
							</h5>

							<hr>
							<h5 class="mt-4 mb-3 f-w-500">{{ __('À propos du propriétaire') }}</h5>

							<div class="d-inline-flex align-items-center justify-content-start w-100 mb-3">
								<i class="ti ti-mail me-2"></i>
								<p class="mb-0">{{ $vehicle->user->email }}</p>
							</div>

							<div class="d-inline-flex align-items-center justify-content-start w-100 mb-3">
								<i class="ti ti-phone me-2"></i>
								<p class="mb-0">{{ $vehicle->user->phone }}</p>
							</div>

							<div class="d-inline-flex align-items-center justify-content-start w-100 mb-3">
								<i class="ph-duotone ph-church me-2 f-18"></i>
								<p class="mb-0">{{ $vehicle->user->church->name }}</p>
							</div>

						</div>
					</div>
				</div>

				<div class="card product-card">
					<div class="card-img-top">
						<a href="#">
							<img
								src="{{Storage::url($vehicle->image?->image_path)}}"
								data-lightbox="{{Storage::url($vehicle->image?->image_path)}}"
								onerror="this.src='{{ asset("assets/images/empty-image.png") }}'"
								alt="image" class="img-prod img-fluid mb-2">
						</a>
					</div>
				</div>
			</div>
			<div class="col-lg-8 col-xxl-8">
				<div class="card">
					<div class="card-body">
						<div class="row">

							<div class="col-md-6">

								<h5 class="mt-4 mb-3 f-w-500">{{ __('Assurance') }}</h5>
								<ul>
									<li class="mb-2">{{ __('Reference') }}&nbsp;: {{ $vehicle->assurance->reference }} </li>
									<li class="mb-2">{{ __('Date délivrance') }}
										&nbsp;: {{ formatDateBasedOnLocale($vehicle->assurance->issue_date) }}</li>
									<li class="mb-2">{{ __("Date d'expiration") }}&nbsp;:
										{{ formatDateBasedOnLocale($vehicle->assurance->expiration_date) }}</li>
									<li class="mb-2 {{ $vehicle->getAssuranceColor()}}">
										{{ __('Jours restants') }}&nbsp;:
										{{ $vehicle->assurance->expiration_date->isPast() ? __("Expirée") : diffInDays($vehicle->assurance->expiration_date) }}
									</li>
									<li class="mb-2">{{ __("Compagnie d'assurance") }}&nbsp;: {{ $vehicle->company?->name ?? '-' }}</li>
								</ul>
								<hr>

								<h5 class="mt-4 mb-3 f-w-500">{{ __('Visite Technique') }}</h5>
								<ul>

									<li class="mb-2">{{ __('Reference') }}&nbsp;: {{ $vehicle->visiteTechnique->reference }} </li>

									<li class="mb-2">{{ __('Date délivrance') }}
										&nbsp;: {{ formatDateBasedOnLocale($vehicle->visiteTechnique->issue_date) }}</li>

									<li class="mb-2">{{ __("Date d'expiration") }}&nbsp;:
										{{ formatDateBasedOnLocale($vehicle->visiteTechnique->expiration_date) }}</li>
									{{--			@dd(today()->isBefore($vehicle->visiteTechnique->expiration_date))--}}
									<li class="mb-2 {{$vehicle->getVisiteTechniqueColor()}}">
										{{ __('Jours restants') }}&nbsp;:
										{{ ($diff = diffInDays($vehicle->visiteTechnique->expiration_date)) > 1 ? $diff : __("Expirée") }}
									</li>
								</ul>

							</div>

							<div class="col-md-6">
								<h5 class="my-3">{{ $vehicle->brand . ' ' . $vehicle->immatriculation }}</h5>

								<h5 class="mt-4 mb-3 f-w-500">{{ __('Informations supplémentaires') }}</h5>
								<ul>
									<li class="mb-2">{{ __('Marque') }}&nbsp;: {{ $vehicle->brand }} </li>
									<li class="mb-2">{{ __('Model') }}&nbsp;: {{ $vehicle->model }}</li>
									<li class="mb-2">{{ __('Immatriculation') }}&nbsp;:
										{{ $vehicle->immatriculation }}</li>
									<li class="mb-2">{{ __('Couleur') }}&nbsp;: {{ $vehicle->color }}</li>
								</ul>

								<hr>

								<h5 class="mt-4 mb-3 f-w-500">{{ __('Taxe sur Véhicule Motorisé') }}</h5>
								<ul>
									<li class="mb-2">{{ __('Reference') }}&nbsp;: {{ $vehicle->tvm->reference }} </li>
									{{--									<li class="mb-2">{{ __('Date délivrance') }}&nbsp;: -</li>--}}
									<li class="mb-2">{{ __("Année de validité") }}&nbsp;:
										{{ $vehicle->tvm->expiration_date->year }}</li>
									<li class="mb-2">{{ __('Jours restants') }}&nbsp;:
										{{ ($diff = diffInDays($vehicle->tvm->expiration_date)) > 0 ? $diff : '--' }}
									</li>
								</ul>

								<hr>

								<h5 class="mt-4 mb-3 f-w-500">{{ __('Carte grise') }}</h5>
								<ul>
									<li class="mb-2">{{ __('Reference') }}&nbsp;: {{ $vehicle->carteGrise->reference }} </li>
									{{--									<li class="mb-2">{{ __('Date délivrance') }}&nbsp;: {{ formatDateBasedOnLocale($vehicle->carteGrise->issue_date) }}</li>--}}
									{{--									<li class="mb-2">{{ __("Date d'expiration") }}&nbsp;:--}}
									{{--										{{ formatDateBasedOnLocale($vehicle->carteGrise->expiration_date) }}</li>--}}
								</ul>

							</div>
						</div>
					</div>
				</div>

				@include("vehicles.partials._papers-image")
			</div>
		</div>

		@include("vehicles.partials._decision-modal")

	</form>
	@include('partials._light-box-modal')
@endsection

@section('script')

	<script>
		var lightboxModal = new bootstrap.Modal(document.getElementById('lightboxModal'));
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

		function removeClassByPrefix(node, prefix) {
			for (let i = 0; i < node.classList.length; i++) {
				let value = node.classList[i];
				if (value.startsWith(prefix)) {
					node.classList.remove(value);
				}
			}
		}
	</script>

	<script>

		let decisionInput = document.getElementById('decision');
		let decisionText = document.getElementById('decision-text');
		let decisionTitle = document.getElementById('decision-title');
		let decisionGroup = document.getElementById('decision-group');
		let decisionType = document.getElementById('decision-type');
		let decisionMotif = document.getElementById('decision-motif');
		let decisionForm = document.getElementById('decision-form');
		let TitleModal = document.getElementById('title-modal');

		let partialValidationUrl = '{{ route("vehicles.store-one-paper-validation", ["vehicle" => $vehicle, "paper" => "the_paper"]) }}'

		function validate(validationText, paperId = null) {
			if (paperId) {
				decisionForm.action = partialValidationUrl.replace("the_paper", paperId)
			}
			console.log("decisionForm: ", decisionForm.action);
			decisionInput.value = "1";
			decisionText.innerHTML = validationText;
			TitleModal.innerText = '{{ __('Validation des pièces du véhicule') }}';
			decisionGroup.style.display = 'none';
			decisionType.selectedIndex = 0;
			decisionMotif.value = null;
		}

		function unValidate(unValidationText, paperId = null) {
			if (paperId) {
				decisionForm.action = partialValidationUrl.replace("the_paper", paperId)
			}
			console.log("decisionForm un: ", decisionForm.action);
			decisionInput.value = "0";
			decisionText.innerHTML = unValidationText;
			TitleModal.innerText = '{{ __('Rejeter la validation des pièces du véhicule') }}';
			decisionGroup.style.display = 'block';
		}
	</script>
@endsection
