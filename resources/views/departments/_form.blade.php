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
		<div class="card-body">
			<input type="hidden" name="name" value="{{ $department->name }}">
			<div class="row">
				<div class="form-group col-md-6">
					<x-forms.label :content="__('Nom du département')" for="name"/>
					<input class="form-control" name="name" id="name" placeholder=""
								 value="{{ old('name', $department->name) }}">
					<x-forms.error key="name"/>
				</div>

				<div class="form-group col-md-6">
					<x-forms.label :content="__('Acronyme du département')" for="acronym"/>
					<input class="form-control" name="acronym" id="acronym" placeholder=""
								 value="{{ old('acronym', $department->acronym) }}">
					<x-forms.error key="acronym"/>
				</div>
			</div>

			<div class="form-group">
				<x-forms.label :content="__('Responsable du département')" for="responsable" required="0"/>
				<select class="form-control" id="responsable" name="responsable" data-trigger>
					@forelse($responsables as $responsable)
						<option
							value="{{ $responsable->id }}" @selected(old('responsable', $department->admin_id) === $responsable->id)>{{ $responsable->getFullName() }}</option>
					@empty
						<option value>{{__("Aucun utilisateur n'a encore été enregistré")}}</option>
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
</div>
