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
	<div class="card-body">
		<input type="hidden" name="name" value="{{ $department->name }}">
		<div class="form-group">
			<x-forms.label :content="__('Nom du departement')" for="name"/>
			<input class="form-control" name="name" id="name" placeholder="Departement des choristes"
						 value="{{ old('name', $department->name) }}">
			<x-forms.error key="name"/>
		</div>

		<div class="form-group">
			<x-forms.label :content="__('Responsable du departement')" for="responsable_id"/>
			<select class="form-control" id="responsable" name="responsable_id">
				@forelse($responsables as $responsable)
					<option
						value="{{ $responsable->id }}" @selected(old('responsable', $department->user_id) === $responsable->id)>{{ $responsable->lastname . ' ' . $responsable->firstname}}</option>
				@empty
					<option value>Aucun utilisateur n'a encore été enregistré</option>
				@endforelse
			</select>
			<x-forms.error key="responsable"/>
		</div>

	</div>
	<div class="card-footer text-end">
		<button class="btn btn-primary">
			{{ __('Enregistrer') }}
		</button>
	</div>
</form>
