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
		<div class="form-group"> 
			<x-forms.label :content="__('Nom du programme')" for="name"/>
			<input class="form-control" name="name" id="name" placeholder="{{__('Nom du programme')}}"
						 value="{{ old('name', $program->name) }}">
			<x-forms.error key="name"/>
		</div>

		<div class="form-group">
			<x-forms.label :content="__('Thème du programme')" for="theme"/>
			<input class="form-control" name="theme" id="theme" placeholder="{{__('Thème du programme')}}"
						 value="{{ old('theme', $program->theme) }}">
			<x-forms.error key="theme"/>
		</div>

		<div class="form-group">
			<x-forms.label :content="__('Type du programme')" for="type"/>
			<select class="form-control" id="type" name="type">
				@foreach($types as $type)
					<option
						value="{{ $type->value }}" @selected(old('type', $program->type?->value) === $type->value)>{{ $type->value }}</option>
				@endforeach
			</select>
			<x-forms.error key="type"/>
		</div>

		<div class="form-group">
			<x-forms.label :content="__('Église')" for="church"/>
			<select class="form-control" id="church" name="church">
				@forelse($churches as $church)
					<option
						value="{{ $church->id }}" @selected(old('church', $program->church_id ?? $defaultChurch) === $church->value)>{{ $church->name }}</option>
				@empty
					<option value>{{ __("Aucune église n'a encore été enregistrée") }}</option>
				@endforelse
			</select>
			<x-forms.error key="church"/>
		</div>
	</div>
	<div class="card-footer text-end">
		<button class="btn btn-primary">
			{{ __('Enregistrer') }}
		</button>
	</div>
</form>
