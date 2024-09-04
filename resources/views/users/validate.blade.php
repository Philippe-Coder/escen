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
				<x-forms.label :content="__('Adresse email')" for="name" required="0"/>
				<input type="text" id="name" class="form-control" value="{{ $user->email }}" readonly>
			</div>

			<div class="form-group col-md-6">
				<x-forms.label :content="__('Téléphone')" for="name" required="0"/>
				<input type="text" id="name" class="form-control" value="{{ $user->phone }}" readonly>
			</div>

			<div class="form-group col-md-6">
				<x-forms.label :content="__('Département')" for="name" required="0"/>
				<input type="text" id="name" class="form-control" value="{{ $user->department?->name ?? __('Non assigné') }}"
							 readonly>
			</div>

			<div class="form-group col-md-6">
				<x-forms.label :content="__('Genre')" for="name" required="0"/>
				<input type="text" id="name" class="form-control" value="{{ __($user->gender->value)  }}" readonly>
			</div>

			<div class="form-group col-md-6">
				<x-forms.label :content="__('Photo d\'identité')" for="name" required="0"/>
				// Corriger l'affichage de la photo d'identité
{{--				<button type="button" id="name" class="btn btn-primary col-12" data-pc-animate="blur" data-bs-toggle="modal"--}}
{{--								data-bs-target="#previewer"--}}
{{--								onclick='feelPreviewer("{{ Storage::url($user->getIdCardImage()) }}", "{{ __("Carte Nationale d'Identité") }}")'>--}}
{{--					<i class="ph-duotone ph-eye"></i> {{ __("Voir la pièce d'identité") }}--}}
{{--				</button>--}}
			</div>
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
		const validationText = "{!! getSentence("account-validation-confirm-message") !!}";
		const unValidationText = "{!! getSentence("account-unValidation-confirm-message")  !!}";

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
