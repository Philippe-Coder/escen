<form action="{{ $action }}" method="post" enctype="multipart/form-data">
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

		<div class="form-group">
			<x-forms.label :content="__('Le nom de l\'activité')" for="name"/>
			<input class="form-control" name="name" id="name" placeholder="{{ __('Le nom de l\'activité') }}"
						 value="{{ old('name', $activity->name) }}">
			<x-forms.error key="name"/>
		</div>

		<div class="form-group">
			<x-forms.label :content="__('Description de l\'activité')" for="content"/>
			<textarea class="form-control" name="content" id="content" placeholder="{{ __('') }}"
			>{{old('content', $activity->content)}}</textarea>
			<x-forms.error key="content"/>
		</div>

		<div class="form-group">
			<x-forms.label :content="__('Programme')" for="program"/>
			<select class="form-control" id="program" name="program">
				@forelse($programs as $program)
					<option
						value="{{ $program->id }}" @selected(old('program', $activity->user_id) === $program->id)>{{ $program->name }}</option>
				@empty
					<option value>{{ __("Aucun programme n'a encore été enregistré") }}</option>
				@endforelse
			</select>
			<x-forms.error key="program"/>
		</div>

		<div class="form-group">
			<x-forms.label :content="__('Date et heure de tenue de l\'activité')" for="date"/>
			<input class="form-control" type="datetime-local" name="date" id="date"
						 value="{{ old('date', $activity->date?->format('Y-m-d H:i')) }}">
			<x-forms.error key="date"/>
		</div>

		<div class="form-group">
			<x-forms.label :content="__('Lieu de tenu l\'activité')" for="location"/>
			<input class="form-control" name="location" id="location" placeholder="{{ __('') }}"
						 value="{{ old('location', $activity->location) }}" autocomplete="off">
			<x-forms.error key="location"/>
		</div>

		<div class="form-group">
			<x-forms.label :content="__('localisation GOOGLE MAP du lieu de tenu de l\'activité')" for="maps_location"/>
			<input class="form-control" name="maps_location" id="maps_location" placeholder="{{ __('https://...') }}"
						 type="url" value="{{ old('maps_location', $activity->maps_location) }}">
			<x-forms.error key="maps_location"/>
		</div>

		<div class="form-group">
			<x-forms.label :content="__('Les images de couverture de l\'activité')" for="images"/>
			<input class="form-control" multiple name="images[]" type="file" accept="images/*" id="images">
			<x-forms.error key="images"/>
		</div>

	</div>
	<div class="card-footer text-end">
		<button class="btn btn-primary">
			{{ __('Enregistrer') }}
		</button>
	</div>
</form>

@section('script')
	<script src="{{ asset('assets/js/plugins/type-ahead.min.js') }}"></script>

	<script>
		let th = new TypeAhead(document.getElementById('location'), @json($locations));
		th.minLength = 1;
		th.classNames = {
			input: 'Typeahead-input',
			hint: 'cursor',
			selectable: 'Typeahead-selectable'
		};
	</script>
@endsection
