@extends('base', [
	'title' => __("Détails d'un utilisateur"),
	'page_name' => __("Détails d'un utilisateur"),
	'breadcrumbs' => [
        __("Utilisateurs") => [
			'text' => __('Utilisateurs'),
			'url' => route('users.verified')
    ],
		$user->getFullName(),
		__('Détails')
	]
])

@section('content')

	<div class="card ">
		<div class="card-body row">
			<div class="form-group col-md-6">
				<x-forms.label :content="__('Nom & prénoms')" for="name" required="0"/>
				<input class="form-control" name="name" id="name" placeholder="{{ __('') }}"
							 value="{{ ( $user->GetFullName()) }}" readonly>
				<x-forms.error key="name"/>
			</div>

			<div class="form-group col-md-6">
				<x-forms.label :content="__('Department')" for="department_id" required="0"/>
				<input class="form-control" name="department" id="department_id"
							 value="{{ ( $user->department?->name ?? __('Non assigné')) }}" readonly>
				<x-forms.error key="department"/>
			</div>

			<div class="form-group col-md-6">
				<x-forms.label :content="__('Date de validation')" for="date" required="0"/>
				<input class="form-control" name="date" id="date"
							 value="{{ ( $user->validated_at?->format(' j F Y ')) }}" readonly>
				<x-forms.error key="date"/>
			</div>

			<div class="card-footer text-end">
				<button class="btn btn-primary " data-pc-animate="blur" type="button" data-bs-toggle="modal"
								data-bs-target="#decision-modal" onclick="validate();">
					{{ __('Bannir') }}
				</button>
			</div>
		</div>
	</div>

@endsection
