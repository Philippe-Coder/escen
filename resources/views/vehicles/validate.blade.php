@php use Illuminate\Support\Facades\Storage; @endphp
@extends('base', [
	'title' => __('Validation des véhicules'),
	'page_name' => __('Validation des véhicules'),
	'breadcrumbs' => [
		__('Validation des véhicules'),
	  __('Valider')
  ],
])

@section('content')
	<form action="{{ route('vehicles.store-verification', $vehicle) }}" method="post">
		@csrf @method('patch')
		<input type="hidden" name="decision" id="decision">

		<div class="row">
			<div class="col-lg-4 col-xxl-4">
				<div class="card">
					<div class="card-body position-relative">
						<div class="text-center mt-3">
							<div class="chat-avtar d-inline-flex mx-auto">
								<img class="rounded-circle img-fluid wid-70"
										 src="{{ Storage::url($vehicle->user->getProfilePicture()) }}" alt="User image">
							</div>
							<h5 class="mb-0">{{ $vehicle->user->getFullName() }}</h5>

							<hr class="my-3 border border-secondary-subtle">
							<h5 class="mt-4 mb-3 f-w-500">{{ __('Information supplémentaire') }}</h5>

							<div class="d-inline-flex align-items-center justify-content-start w-100 mb-3">
								<i class="ti ti-mail me-2"></i>
								<p class="mb-0">{{ $vehicle->user->email }}</p>
							</div>

							<div class="d-inline-flex align-items-center justify-content-start w-100 mb-3">
								<i class="ti ti-phone me-2"></i>
								<p class="mb-0">{{ $vehicle->user->phone }}</p>
							</div>

							<div class="d-inline-flex align-items-center justify-content-start w-100 mb-3">
								<i class="fas fa-venus-mars me-2"></i>
								<p class="mb-0">{{ $vehicle->user->gender }}</p>
							</div>

							<hr class="my-3 border border-secondary-subtle">
							<h5 class="mt-4 mb-3 f-w-500">{{ __('Information supplémentaire') }}</h5>
							<div class="d-inline-flex align-items-center justify-content-start w-100 mb-3">
								<i class="fas fa-venus-mars me-2"></i>
								<p class="mb-0">{{ __('Reference') }}&nbsp;: {{ $vehicle->brand }} </p>
							</div>

							<div class="d-inline-flex align-items-center justify-content-start w-100 mb-3">
								<i class="fas fa-venus-mars me-2"></i>
								<p class="mb-0">{{ __('Date délivrance') }}&nbsp;: {{ $vehicle->model }}</p>
							</div>

							<div class="d-inline-flex align-items-center justify-content-start w-100 mb-3">
								<i class="fas fa-venus-mars me-2"></i>
								<p class="mb-0">{{ __("Date d'expiration") }}&nbsp;:
									{{ $vehicle->immatriculation }}</p>
							</div>

							<hr class="my-3 border border-secondary-subtle">
							<h5 class="mt-4 mb-3 f-w-500">{{ __('Permis de conduire') }}</h5>
							<div class="d-inline-flex align-items-center justify-content-start w-100 mb-3">
								<i class="fas fa-venus-mars me-2"></i>
								<p class="mb-0">{{ __('Reference') }}&nbsp;: {{ $vehicle->brand }} </p>
							</div>

							<div class="d-inline-flex align-items-center justify-content-start w-100 mb-3">
								<i class="fas fa-venus-mars me-2"></i>
								<p class="mb-0">{{ __('Date délivrance') }}&nbsp;: {{ $vehicle->model }}</p>
							</div>

							<div class="d-inline-flex align-items-center justify-content-start w-100 mb-3">
								<i class="fas fa-venus-mars me-2"></i>
								<p class="mb-0">{{ __("Date d'expiration") }}&nbsp;: {{ $vehicle->immatriculation }}</p>
							</div>

						</div>
					</div>
				</div>
			</div>
			<div class="col-lg-8 col-xxl-8">
				<div class="card">
					<div class="card-body">
						<div class="row">
							<div class="col-md-6">
								<div class="sticky-md-top product-sticky">
									<div id="carouselExampleCaptions" class="carousel slide ecomm-prod-slider"
											 data-bs-ride="carousel">
										<div class="carousel-inner bg-light rounded position-relative">
											<div class="card-body position-absolute bottom-0 end-0">
												<ul class="list-inline ms-auto mb-0 prod-likes">
													<li class="list-inline-item m-0">
														<a href="#!"
															 class="avtar avtar-xs text-white text-hover-primary">
														</a>
													</li>
												</ul>
											</div>

											<div class="carousel-item {{ 'active' }}">
												<img src="{{ Storage::url($vehicle->image->image_path) }}" class="d-block w-100"
														 alt="{{ $vehicle->type->name }}"/>
											</div>
											@foreach ($vehicle->papers as $key => $paper)
												<div class="carousel-item">
													<img src="{{ Storage::url($paper->image->image_path) }}"
															 class="d-block w-100" alt="{{ $paper->type }}"/>
												</div>
											@endforeach
										</div>
										<ol
											class="carousel-indicators position-relative product-carousel-indicators my-sm-3 mx-0">
											<li data-bs-target="#carouselExampleCaptions"
													data-bs-slide-to="0"
													class="w-25 h-auto active position-relative">
												<img src="{{ Storage::url($vehicle->image->image_path) }}"
														 data-lightbox="{{ Storage::url($vehicle->image->image_path) }}"
														 class="d-block wid-50 rounded" alt="Product images"/>
											</li>
											@foreach ($vehicle->papers as $key => $paper)
												<li data-bs-target="#carouselExampleCaptions"
														data-bs-slide-to="{{ ++$key }}"
														class="w-25 h-auto {{ $key == 0 ? 'active' : '' }}">
													<img src="{{ Storage::url($paper->image->image_path) }}"
															 data-lightbox="{{ Storage::url($paper->image->image_path) }}"
															 class="d-block wid-50 rounded" alt="{{$paper->name}} images"/>
												</li>
											@endforeach
										</ol>
									</div>
								</div>

							</div>
							<div class="col-md-6">
								<h5 class="my-3">{{ $vehicle->brand . ' ' . $vehicle->immatriculation }}</h5>

								<h5 class="mt-4 mb-3 f-w-500">{{ __('Information supplémentaire') }}</h5>
								<ul>
									<li class="mb-2">{{ __('Marque') }}&nbsp;: {{ $vehicle->brand }} </li>
									<li class="mb-2">{{ __('Model') }}&nbsp;: {{ $vehicle->model }}</li>
									<li class="mb-2">{{ __('Immatriculation') }}&nbsp;:
										{{ $vehicle->immatriculation }}</li>
									<li class="mb-2">{{ __('Couleur') }}&nbsp;: {{ $vehicle->color }}</li>
									<li class="mb-2">{{ __('Propriétaire') }}&nbsp;:
										{{ $vehicle->user->getFullName() }}
										<x-blank-link :route="route('app-users.show', $vehicle->user)"/>
									</li>

								</ul>

								<h5 class="mt-4 mb-3 f-w-500">{{ __('Taxe sur Véhicule Motorisé') }}</h5>
								<ul>
									<li class="mb-2">{{ __('Reference') }}&nbsp;: {{ $vehicle->tvm->reference }} </li>
									<li class="mb-2">{{ __('Date délivrance') }}
										&nbsp;: {{ formatDateBasedOnLocale($vehicle->tvm->issue_date) }}</li>
									<li class="mb-2">{{ __("Date d'expiration") }}&nbsp;:
										{{ formatDateBasedOnLocale($vehicle->tvm->expiration_date) }}</li>
									<li class="mb-2">{{ __('Jours restants') }}&nbsp;:
										{{ ($diff = now()->diffInDays($vehicle->assurance->expiration_date)) > 0 ? $diff : '-' }}
									</li>
								</ul>

								<h5 class="mt-4 mb-3 f-w-500">{{ __('Assurance') }}</h5>
								<ul>
									<li class="mb-2">{{ __('Reference') }}&nbsp;: {{ $vehicle->assurance->reference }} </li>
									<li class="mb-2">{{ __('Date délivrance') }}
										&nbsp;: {{ formatDateBasedOnLocale($vehicle->assurance->issue_date) }}</li>
									<li class="mb-2">{{ __("Date d'expiration") }}&nbsp;:
										{{ formatDateBasedOnLocale($vehicle->assurance->expiration_date) }}</li>
									<li class="mb-2">{{ __('Jours restants') }}&nbsp;:
										{{ ($diff = now()->diffInDays($vehicle->assurance->expiration_date)) > 0 ? $diff : '-' }}
									</li>
								</ul>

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

					@if(session('ShowButton') === true)
						<div class="card-footer">
							<div class="row">
								<div class="col-6">
									<div class="d-grid">
										<button type="button" class="btn btn-primary" onclick="validate();"
														data-bs-toggle="modal" data-bs-target="#decision-modal">
											<i class="ph-duotone ph-circle-wavy-check"></i> &nbsp;{{ __('Valider') }}</button>
									</div>
								</div>
								<div class="col-6">
									<div class="d-grid">
										<button type="button" class="btn btn-outline-secondary" onclick="unValidate();"
														data-bs-toggle="modal" data-bs-target="#decision-modal">
											<i
												class="ph-duotone ph-circle-wavy-warning"></i>&nbsp;{{ __('Invalider') }}</button>
									</div>
								</div>

							</div>
						</div>
					@endif
				</div>
			</div>
		</div>

		<div class="modal fade modal-animate" id="decision-modal" tabindex="-1" aria-hidden="true">
			<div class="modal-dialog">
				<div class="modal-content">
					<div class="modal-header">
						<h5 class="modal-title" id="title-modal"></h5>
						<button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
					</div>
					<div class="modal-body">
						<h5 id="decision-title"></h5>
						<p id="decision-text"></p>
						<div id="decision-group">
							<div class="form-group">
								<x-forms.label :content="__('Type de rejet')" for="decision-type"/>
								<select class="form-select" name="type" id="decision-type">
									<option value>{{ __('Choisissez un type de décision') }}</option>
									@foreach ($types as $type)
										<option value="{{ $type->value }}">{{ $type->translated() }}</option>
									@endforeach
								</select>
							</div>
							<div class="form-group">
								<x-forms.label :content="__('Motif de rejet du compte')" for="decision-motif"/>
								<span class="text-sm text-warning">{{ __("Ce motif sera envoyé à l'utilisateur") }}</span>
								<textarea name="motif" id="decision-motif" class="form-control"
													placeholder="{{ __('Motifs') }}">{{ old('motif') }}</textarea>
							</div>
						</div>
					</div>
					<div class="modal-footer">
						<button type="button" class="btn btn-outline-secondary"
										data-bs-dismiss="modal">{{ __('Fermer') }}</button>
						<button type="submit"
										class="btn btn-primary shadow-2">{{ __('Appliquer ma décision') }}</button>
					</div>
				</div>
			</div>
		</div>
	</form>
	@include('partials._light-box')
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
		const validationText = "{!! getSentence("vehicle-validation-confirm-message") !!}";
		const unValidationText = "{!! getSentence("vehicle-unValidation-confirm-message") !!}";

		let decisionInput = document.getElementById('decision');
		let decisionText = document.getElementById('decision-text');
		let decisionTitle = document.getElementById('decision-title');
		let decisionGroup = document.getElementById('decision-group');
		let decisionType = document.getElementById('decision-type');
		let decisionMotif = document.getElementById('decision-motif');
		let TitleModal = document.getElementById('title-modal');

		function validate() {
			decisionInput.value = "1";
			decisionText.innerText = validationText;
			TitleModal.innerText = '{{ __('Validation des pieces de la voiture') }}';
			decisionGroup.style.display = 'none';
			decisionType.selectedIndex = 0;
			decisionMotif.value = null;
		}

		function unValidate() {
			decisionInput.value = "0";
			decisionText.innerText = unValidationText;
			TitleModal.innerText = '{{ __('Rejeter la demande de validation des pieces de la voiture') }}';
			decisionGroup.style.display = 'block';
		}
	</script>
@endsection
