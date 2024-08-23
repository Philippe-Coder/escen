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
	</div>
	<div class="card-footer text-end">
		<button class="btn btn-primary">
			{{ __('Enregistrer') }}
		</button>
	</div>
</form>

@section('script')
	<script>
		initTypeAheadInput('theme', @json($oldData->pluck('theme')));
		initTypeAheadInput('name', @json($oldData->pluck('name')));
	</script>
@endsection
