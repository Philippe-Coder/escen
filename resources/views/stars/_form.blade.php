<div class="card">
	<form action="{{ $action }}" method="post">
		@csrf
		@isset($method)
			@method('PUT')
		@endisset
		<div class="card-header text-end">
			<button class="btn btn-primary">
				{{ __('Enregistrer') }}
			</button>
		</div>
		<div class="card-body row">
			<div class="form-group col-md-6">
				<x-forms.label :content="__('Nom du STAR')" for="lastname"/>
				<input class="form-control" type="text" name="lastname" id="lastname" placeholder="{{ __('Nom') }}"
							 value="{{ old('lastname', $star->lastname) }}">
				<x-forms.error key="lastname"/>
			</div>

			<div class="form-group col-md-6">
				<x-forms.label :content="__('Prénoms du STAR')" for="firstname"/>
				<input class="form-control" type="text" name="firstname" id="firstname" placeholder="{{ __("Prénom") }}"
							 value="{{ old('firstname', $star->firstname) }}">
				<x-forms.error key="firstname"/>
			</div>

			<div class="form-group col-md-6">
				<x-forms.label :content="__('Adresse email du STAR')" for="email"/>
				<input class="form-control" type="email" name="email" id="email" placeholder="{{ __("Email") }}"
							 value="{{ old('email', $star->email) }}">
				<x-forms.error key="email"/>
			</div>

			<div class="form-group col-md-6">
				<x-forms.label :content="__('Numéro de téléphone (avec indicatif)')" for="phone" required="0"/>
				<input class="form-control" type="tel" name="phone" id="phone"
							 placeholder="{{ __("Numéro de téléphone (avec indicatif)") }}"
							 value="{{ old('phone', $star->phone) }}">
				<x-forms.error key="phone"/>
			</div>

			<div class="form-group col-md-6">
				<x-forms.label :content="__('Genre de la STAR')" for="gender" required="0"/>
				<select class="form-control" id="gender" name="gender" data-trigger>
					@forelse($genders as $gender)
						<option value="{{ $gender->value }}"
							@selected(old('gender', $star->gender?->value) === $gender->value)>{{ $gender->value }}</option>
					@empty
						<option value>{{ __("Aucun genre n'a encore été sélectionné") }}</option>
					@endforelse
				</select>

				<x-forms.error key="gender"/>
			</div>

			@php($pivots = collect($star->title_uuids))

			<div class="form-group col-md-6">
				<x-forms.label :content="__('Titres du STAR')" for="titles" required/>
				<select class="form-control" id="titles" multiple name="titles[]" data-trigger>
					<option value>{{ __("Sélectionnez les titres du STAR") }}</option>
					@forelse($titles as $title)
						<option value="{{ $title->id }}" @selected($pivots->contains($title->id))>{{ $title->name }}</option>
					@empty
						<option value>{{ __("Aucun titre n'a encore été enregistré") }}</option>
					@endforelse
				</select>
				<x-forms.error key="titles"/>
			</div>

			<div class="form-group col-md-6">
				<x-forms.label :content="__('Role de la STAR')" for="role" required="0"/>
				<select class="form-control" id="role" name="role" data-trigger>
					@forelse($roles as $role)
						<option value="{{ $role->value }}"
							@selected(old('role', $star->role?->value) === $role->value)>{{ $role->value }}</option>
					@empty
						<option value>{{ __("Aucun rôle n'a encore été sélectionné") }}</option>
					@endforelse
				</select>

				<x-forms.error key="phone"/>
			</div>

			<div class="form-group col-md-6">
				<x-forms.label :content="__('Église du STAR')" for="church_id" required="0"/>
				<select class="form-control" id="church_id" name="church_id" data-trigger>
					<option value>{{ __("Sélectionnez l'église du STAR") }}</option>
					@forelse($churches as $church)
						<option value="{{ $church->id }}"
							@selected(old('church_id', $star->church_id ?? auth()->user()->church_id) === $church->id)>{{ $church->name }}</option>
					@empty
						<option value>{{ __("Aucune église n'a encore été enregistré") }}</option>
					@endforelse
				</select>
				<x-forms.error key="church_id"/>
			</div>

			<div class="form-group col-md-6">
				<x-forms.label :content="__('Département du STAR')" for="department_id" required="0"/>
				<select class="form-control" id="department_id" name="department_id" data-trigger>
					<option value>{{ __("Sélectionnez le département du STAR") }}</option>
					@forelse($departments as $department)
						<option value="{{ $department->id }}"
							@selected(old('department_id', $star->department_id) === $department->id)>{{ $department->name }}</option>
					@empty
						<option value>{{ __("Aucun département n'a encore été enregistré") }}</option>
					@endforelse
				</select>
				<x-forms.error key="department_id"/>
			</div>

			<div class="form-group col-md-6">
				<x-forms.label :content="__('Famille d\'Impact du STAR')" for="impact_family_id" required="0"/>
				<select class="form-control" id="impact_family_id" name="impact_family_id" data-trigger>
					<option value>{{ __("Sélectionnez la famille d'impact du STAR") }}</option>
					@forelse($impactFamilies as $impactFamily)
						<option value="{{ $impactFamily->id }}"
							@selected(old('department_id', $star->department_id) === $impactFamily->id)>{{ $impactFamily->name }}
						</option>
					@empty
						<option value>{{ __("Aucun Famille d'Impact n'a encore été enregistrée") }}</option>
					@endforelse
				</select>
				<x-forms.error key="impact_family_id"/>
			</div>
		</div>
		<div class="card-footer text-end">
			<button class="btn btn-primary">
				{{ __('Enregistrer') }}
			</button>
		</div>
	</form>
</div>
