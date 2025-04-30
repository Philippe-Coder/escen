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
		@can('edit', $star)
			<div class="card-header text-end">

				<a href="{{ route('stars.profile.show', $star) }}" class="btn btn-info">
					{{ __('Plus de détails') }}
				</a>

				<a href="{{ route('stars.edit', $star) }}" class="btn btn-primary">
					{{ __('Modifier') }}
				</a>
			</div>
		@endcan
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
				<input type="text" class="form-control" id="department_id" value="{{ $star->department?->name ?? __('Non assigné') }}" readonly>
			</div>

			<div class="form-group col-md-6">
				<x-forms.label :content="__('Département supervisé par le STAR')" for="department_id" required="0"/>
				<input type="text" class="form-control" id="department_id"
							 value="{{ $star->administeredDepartment?->name ?? __('Non assigné') }}" readonly>
			</div>

			<div class="d-inline mb-3">
				<b>@lang("Les titres de l'utilisateur") </b>:
				@forelse($star->titles as $title)
					@unless($loop->first)
						|
					@endunless {{$title->name}}
				@empty
					@lang("Aucun titre de particulier n'est attribué à cet utilisateur")
				@endforelse
			</div>
		</div>
		@can('edit', $star)
			<div class="card-footer text-end">
				<a href="{{ route('stars.profile.show', $star) }}" class="btn btn-info">
					{{ __('Plus de détails') }}
				</a>
				<a href="{{ route('stars.edit', $star) }}" class="btn btn-primary">
					{{ __('Modifier') }}
				</a>
			</div>
		@endcan
	</div>

@endsection
