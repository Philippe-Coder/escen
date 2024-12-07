@extends('base', [
	'title' => __("Détails d'un STAR(e)"),
	'page_name' => __("Détails d'un STAR(e)"),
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
				<x-forms.label :content="__('Nom du STAR(e)')" for="lastname" required="0"/>
				<input class="form-control" type="text" name="lastname" id="lastname" placeholder="{{ __('Nom') }}"
							 value="{{ old('lastname', $star->lastname) }}" readonly>
			</div>

			<div class="form-group col-md-6">
				<x-forms.label :content="__('Prénoms du STAR(e)')" for="firstname" required="0"/>
				<input class="form-control" type="text" name="firstname" id="firstname" placeholder="{{ __("Prénom") }}"
							 value="{{ old('firstname', $star->firstname) }}" readonly>
			</div>

			<div class="form-group col-md-6">
				<x-forms.label :content="__('Adresse email du STAR(e)')" for="email" required="0"/>
				<input class="form-control" type="email" name="email" id="email" placeholder="{{ __("Email") }}"
							 value="{{ old('email', $star->email) }}" readonly>
			</div>

			<div class="form-group col-md-6">
				<x-forms.label :content="__('Numéro de téléphone')" for="phone" required="0"/>
				<input class="form-control" type="tel" name="phone" id="phone" placeholder="{{ __("Numéro de téléphone") }}"
							 value="{{ old('phone', $star->phone) }}" readonly>
			</div>

			<div class="form-group col-md-6">
				<x-forms.label :content="__('Département du STAR(e)')" for="department_id" required="0"/>
				<input type="text" class="form-control" id="department_id" value="{{ $star->department?->name }}" readonly>
			</div>


			@if($star->administeredDepartment)
				<div class="form-group col-md-6">
					<x-forms.label :content="__('Département supervisé par le STAR(e)')" for="department_id" required="0"/>
					<input type="text" class="form-control" id="department_id" value="{{ $star->administeredDepartment->name }}"
								 readonly>
				</div>
			@endif

			<div class="d-inline mb-3">
				<b>@lang("Les titres de l'utilisateur ")</b>:
				@forelse($star->titles as $title)
					@unless($loop->first) | @endunless {{$title->name}}
				@empty
					@lang("Aucun titre de particulier n'est attribué à cet utilisateur")
				@endforelse
			</div>
			<div class="card-footer text-end">
				<a href="{{ route('stars.edit', $star) }}" class="btn btn-primary">
					{{ __('Modifier') }}
				</a>
			</div>
		</div>

@endsection
