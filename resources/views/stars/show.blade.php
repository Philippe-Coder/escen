@extends('base', [
	'title' => __("Détails d'un STAR"),
	'page_name' => __("Détails d'un STAR"),
	'breadcrumbs' => [
				[
			'text' => __('STARS'),
			'url' => route('stars.index')
    ],
		__('Détails')
	]
])

@section('content')
	<div class="card">
		<div class="card-header text-end">
			<a href="{{ route('stars.edit', $star) }}" class="btn btn-primary">
				{{ __('Modifier') }}
			</a>
		</div>
		<div class="card-body row">
			<div class="form-group col-md-6">
				<x-forms.label :content="__('Nom du STAR')" for="lastname" required="0"/>
				<input class="form-control" type="text" name="lastname" id="lastname" placeholder="{{ __('Nom') }}"
							 value="{{ old('lastname', $star->lastname) }}" readonly>
			</div>

			<div class="form-group col-md-6">
				<x-forms.label :content="__('Prénoms du STAR')" for="firstname" required="0"/>
				<input class="form-control" type="text" name="firstname" id="firstname" placeholder="{{ __("Prénom") }}"
							 value="{{ old('firstname', $star->firstname) }}" readonly>
			</div>

			<div class="form-group col-md-6">
				<x-forms.label :content="__('Adresse email du STAR')" for="email" required="0"/>
				<input class="form-control" type="email" name="email" id="email" placeholder="{{ __("Email") }}"
							 value="{{ old('email', $star->email) }}" readonly>
			</div>

			<div class="form-group col-md-6">
				<x-forms.label :content="__('Numéro de téléphone')" for="phone" required="0"/>
				<input class="form-control" type="tel" name="phone" id="phone" placeholder="{{ __("Numéro de téléphone") }}"
							 value="{{ old('phone', $star->phone) }}" readonly>
			</div>

			<div class="form-group col-md-6">
				<x-forms.label :content="__('Département du STAR')" for="department_id" required="0"/>
				<input type="text" class="form-control" id="department_id" value="{{ $star->department?->name }}" readonly>
			</div>


			@if($star->administeredDepartment)
				<div class="form-group col-md-6">
					<x-forms.label :content="__('Département supervisé par le STAR')" for="department_id" required="0"/>
					<input type="text" class="form-control" id="department_id" value="{{ $star->administeredDepartment->name }}" readonly>
				</div>
			@endif

			<div class="card-footer text-end">
				<a href="{{ route('stars.edit', $star) }}" class="btn btn-primary">
					{{ __('Modifier') }}
				</a>
			</div>
		</div>

@endsection
