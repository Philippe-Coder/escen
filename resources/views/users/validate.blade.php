@php use App\Enums\UserValidationStatutEnum;use Illuminate\Support\Facades\Storage; @endphp
@extends('base', [
	'title' => __('Valider une création de compte'),
	'page_name' => __('Valider une création de compte'),
	'breadcrumbs' => [
		__('Validation des comptes'),
		$user->getFullName(),
		__('Valider')
	]
])

@section('content')
	<form action="{{ route('users.store-verification', $user) }}" method="post" class="card">
		@csrf @method('patch')
		<input type="hidden" name="decision" id="decision">
		@if($user->status === UserValidationStatutEnum::PENDING or $user->status === UserValidationStatutEnum::TEMPORALLY_REFUSED )
			<div class="card-header text-end">
				<button class="btn btn-success" data-pc-animate="blur" type="button" data-bs-toggle="modal"
								data-bs-target="#decision-modal" onclick="validate();">
					<i class="ph-duotone ph-circle-wavy-check"></i> {{ __('Valider') }}
				</button>
				<button class="btn btn-danger" type="button" data-pc-animate="blur" type="button" data-bs-toggle="modal"
								data-bs-target="#decision-modal" onclick="unValidate();">
					<i class="ph-duotone ph-circle-wavy-warning"></i> {{ __('Invalider') }}
				</button>
			</div>
		@endif

		<div class="card-body row">
			<div class="form-group col-md-6">
				<x-forms.label :content="__('Nom & prénoms')" for="name" required="0"/>
				<input type="text" id="name" class="form-control" value="{{ $user->getFullName() }}" readonly>
			</div>

			<div class="form-group col-md-6">
				<x-forms.label :content="__('Adresse email')" for="email" required="0"/>
				<input type="text" id="email" class="form-control" value="{{ $user->email }}" readonly>
			</div>

			<div class="form-group col-md-6">
				<x-forms.label :content="__('Téléphone')" for="phone" required="0"/>
				<input type="text" id="phone" class="form-control" value="{{ $user->phone }}" readonly>
			</div>

			<div class="form-group col-md-6">
				<x-forms.label :content="__('Département')" for="department" required="0"/>
				<input type="text" id="department" class="form-control" value="{{ $user->department?->name ?? "--" }}"
							 readonly>
			</div>

			<div class="form-group col-md-6">
				<x-forms.label :content="__('Famille d\'impact')" for="impactFamily" required="0"/>
				<input type="text" id="impactFamily" class="form-control" value="{{ $user->impactFamily?->name ?? "--" }}" readonly>
			</div>

			<div class="form-group col-md-6">
				<x-forms.label :content="__('Genre')" for="gender" required="0"/>
				<input type="text" id="gender" class="form-control" value="{{ __($user->gender->value)  }}" readonly>
			</div>

			@if($user->linkedAdminAccount)
				<a href="{{ route("stars.show", $user->linkedAdminAccount) }}" class="btn btn-primary mb-3">Voir le compte d'administrateur</a>
			@endif

			@if(!is_null($user->idCardImages()?->get()->isNotEmpty()))
				<div class="card overflow-hidden">
					<div class="row g-0 p-2">
						<div class="col-md-4">
							<img src="{{Storage::url($user->idCardImages[0]->image_path)}}" class="img-fluid rounded-md-start" alt="...">
						</div>
						<div class="col-md-4">
							<img src="{{Storage::url($user->idCardImages[1]->image_path)}}" class="img-fluid rounded-md-start" alt="...">
						</div>
						<div class="col-md-4">
							<div class="card-body">
								@php($idCard = $user->idCard->first())
								<h5 class="card-title">{{ $idCard?->type?->translated() ?? "--" }}</h5>
								<p class="card-text">
								<ul>
									<li>@lang("Référence"): {{ $idCard->reference }}</li>
									<li>@lang("Date d'émission"): {{ formatDateBasedOnLocale($idCard->issue_date) }}</li>
									<li>@lang("Date d'expiration"): {{ formatDateBasedOnLocale($idCard->expiration_date) }}</li>
								</ul>
								</p>
								<p class="card-text"><small class="text-muted">Last updated 3 mins ago</small></p>
							</div>
						</div>
					</div>
				</div>
			@endif

			@if(!is_null($user->driverLicenceImages()?->get()?->isNotEmpty()))
				<div class="card overflow-hidden">
					<div class="row g-0 p-2">
						<div class="col-md-4">
							<img src="{{Storage::url($user->driverLicenceImages[0]->image_path)}}" class="img-fluid rounded-md-start" alt="...">
						</div>
						<div class="col-md-4">
							<img src="{{Storage::url($user->driverLicenceImages[1]->image_path)}}" class="img-fluid rounded-md-start" alt="...">
						</div>
						<div class="col-md-4">
							<div class="card-body">
								@php($driverLicence = $user->driverLicence->first())
								<h5 class="card-title">{{ $driverLicence->type?->translated() }}</h5>
								<p class="card-text">
									<ul>
										<li>@lang("Référence"): {{ $driverLicence->reference }}</li>
										<li>@lang("Date d'émission"): {{ formatDateBasedOnLocale($driverLicence->issue_date) }}</li>
										<li>@lang("Date d'expiration"): {{ formatDateBasedOnLocale($driverLicence->expiration_date) }}</li>
									</ul>
								</p>
								<p class="card-text"><small class="text-muted">@lang("Date de dépôt"): {{ formatDatetimeBasedOnLocale($user->updated_at) }}</small></p>
							</div>
						</div>
					</div>
				</div>
			@endif

			@if($user->status === UserValidationStatutEnum::PENDING or $user->status === UserValidationStatutEnum::TEMPORALLY_REFUSED )
				<div class="card-footer text-end">
					<button class="btn btn-success" data-pc-animate="blur" type="button" data-bs-toggle="modal"
									data-bs-target="#decision-modal" onclick="validate();">
						<i class="ph-duotone ph-circle-wavy-check"></i> {{ __('Valider') }}
					</button>
					<button class="btn btn-danger" type="button" data-pc-animate="blur" type="button" data-bs-toggle="modal"
									data-bs-target="#decision-modal" onclick="unValidate();">
						<i class="ph-duotone ph-circle-wavy-warning"></i> {{ __('Invalider') }}
					</button>
				</div>
			@endif
		</div>

		<div class="modal fade modal-animate" id="decision-modal" tabindex="-1"
				 aria-hidden="true">
			<div class="modal-dialog">
				<div class="modal-content">
					<div class="modal-header">
						<h5 class="modal-title">{{ __('Confirmation de Création de Compte') }}</h5>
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
									@foreach($types as $type)
										<option value="{{ __($type->value) }}">{{ $type->translated() }}</option>
									@endforeach
								</select>
							</div>
							<div class="form-group">
								<x-forms.label :content="__('Motif de rejet du compte')" for="decision-motif"/>
								<span class="text-sm text-warning">{{ __("Ce motif sera envoyé à l'utilisateur") }}</span>
								<textarea name="motif" id="decision-motif" class="form-control"
													placeholder="{{ __("Motifs") }}">{{ old('motif') }}</textarea>
							</div>
						</div>
					</div>
					<div class="modal-footer">
						<button type="button" class="btn btn-outline-secondary" data-bs-dismiss="modal">{{ __('Fermer') }}</button>
						<button type="submit" class="btn btn-primary shadow-2">{{ __('Appliquer ma décision') }}</button>
					</div>
				</div>
			</div>
		</div>

	</form>
	@include('partials._previewer')
@endsection

@section('script')
	<script>
		const validationText = "{!! getSentence("account-validation-confirm-message", auth()->user()->locale) !!}";
		const unValidationText = "{!! getSentence("account-unValidation-confirm-message", auth()->user()->locale)  !!}";

		let decisionInput = document.getElementById('decision');
		let decisionText = document.getElementById('decision-text');
		let decisionTitle = document.getElementById('decision-title');
		let decisionGroup = document.getElementById('decision-group');
		let decisionType = document.getElementById('decision-type');
		let decisionMotif = document.getElementById('decision-motif');

		function validate() {
			decisionInput.value = "1";
			decisionText.innerText = validationText;
			// decisionTitle.innerText = '{{ __("Confirmer la création du compte") }}' + " :";
			decisionGroup.style.display = 'none';
			decisionType.selectedIndex = 0;
			decisionMotif.value = null;
		}

		function unValidate() {
			decisionInput.value = "0";
			decisionText.innerText = unValidationText;
			// decisionTitle.innerText = '{{__("Refuser la création du compte")}}' + " :";
			decisionGroup.style.display = 'block';
		}

	</script>
@endsection
