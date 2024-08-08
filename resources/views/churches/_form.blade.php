<form action="{{ route('churches.store') }}" method="post">
	@csrf
	<div class="card-header text-end">
		<button class="btn btn-primary">
			Enregistrer
		</button>
	</div>
	<div class="card-body">
		<input type="hidden" name="name" value="{{ $church->name }}">
		<div class="form-group">
			<x-forms.label content="Nom de l'église" for="name"/>
			<input class="form-control" name="name" id="name" placeholder="ICC LOMÉ"
						 value="{{ old('name', $church->name) }}">
			<x-forms.error key="name"/>
		</div>

		<div class="form-group">
			<x-forms.label content="Responsable de l'église" for="responsable"/>
			<select class="form-control" id="responsable" name="responsable">
				@forelse($responsables as $responsable)
					<option
						value="{{ $responsable->id }}" @selected(old('responsable', $church->user_id) === $responsable->id)>{{ $responsable->lastname . ' ' . $responsable->firstname}}</option>
				@empty
					<option value>Aucune église n'a encore été enregistrée</option>
				@endforelse
			</select>
			<x-forms.error key="type"/>
		</div>
	</div>
	<div class="card-footer text-end">
		<button class="btn btn-primary">
			Enregistrer
		</button>
	</div>
</form>
