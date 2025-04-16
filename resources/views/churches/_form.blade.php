@php use App\Models\Admin; @endphp
<form action="{{ $action }}" method="post">
	@csrf
	@isset($method)
		@method('put')
	@endisset
	<div class="card-header text-end">
		<button class="btn btn-primary">
			{{ __('Enregistrer') }}
		</button>
	</div>
	<div class="card-body">
		<input type="hidden" name="name" value="{{ $church->name }}">
		<div class="form-group">
			<x-forms.label :content="__('Nom de l\'église')" for="name"/>
			<input class="form-control" name="name" id="name" placeholder="ICC LOMÉ"
						 value="{{ old('name', $church->name) }}">
			<x-forms.error key="name"/>
		</div>

		<div class="form-group">
			<x-forms.label :content="__('Responsable de l\'église')" for="responsable"/>
			<select class="form-control" id="responsable" name="responsable">
				@forelse($responsables as $responsable)
					<option
						value="{{ $responsable->id }}" @selected(old('responsable', $church->admin_id) === $responsable->id)>{{ $responsable->getFullName()}}
					</option>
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
