@php use App\Enums\DayEnum; @endphp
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
		<div class="form-group">
			<x-forms.label :content="__('Nom du programme')" for="name"/>
			<input class="form-control" name="name" id="name" placeholder="{{ __('Nom du programme') }}"
						 value="{{ old('name', $program->name) }}">
			<x-forms.error key="name"/>
		</div>

		<div class="form-group">
			<x-forms.label :content="__('Thème du programme')" for="theme"/>
			<input class="form-control" name="theme" id="theme" placeholder="{{ __('Thème du programme') }}"
						 value="{{ old('theme', $program->theme) }}">
			<x-forms.error key="theme"/>
		</div>

		<div class="form-group">
			<x-forms.label :content="__('Type du programme')" for="type"/>
			<select class="form-control" id="type" name="type">
				@foreach($types as $type)
					<option value="{{ $type->value }}" @selected(old('type', $program->type?->value) === $type->value)>
						{{ $type->value }}
					</option>
				@endforeach
			</select>
			<x-forms.error key="type"/>
		</div>

		<div class="form-group col-md-6 col-lg-3">
			<x-forms.label :content="__('Jour habituel du programme')" for="day" :required="0"/>
			<select class="form-control" id="day" name="day" data-trigger>
				<option value selected>@lang("Veuillez sélectionner un jour")</option>
				@foreach(DayEnum::cases() as $day)
					<option value="{{ $day->value }}" @selected(old('day', $program->day?->value) === $day->value)>
						{{ $day->getName() }}
					</option>
				@endforeach
			</select>
			<x-forms.error key="day"/>
		</div>

		<div class="form-group col-md-6 col-lg-3">
			<x-forms.label :content="__('Salle')" for="room" :required="0"/>
			<input class="form-control" name="room" id="room" value="{{ old('room', $program->room?->name) }}">
			<x-forms.error key="room"/>
		</div>

		<div class="form-group col-md-6 col-lg-3">
			<x-forms.label :content="__('Heure de début')" for="start_hour" :required="0"/>
			<input type="time" class="form-control" name="start_hour" id="start_hour"
						 value="{{ old('start_hour', $program->start_hour?->format("H:i")) }}">
			<x-forms.error key="start_hour"/>
		</div>

		<div class="form-group col-md-6 col-lg-3">
			<x-forms.label :content="__('Heure de fin')" for="end_hour" :required="0"/>
			<input type="time" class="form-control" name="end_hour" id="end_hour"
						 value="{{ old('end_hour', $program->end_hour?->format("H:i")) }}">
			<x-forms.error key="end_hour"/>
		</div>

		<div class="form-group col-lg-4">
			<x-forms.label :content="__('Type')" for="activity-type" :required="0"/>
			<div class="col-12 row">
				<div class="col-6">
					<div class="form-check form-check-inline">
						<input class="form-check-input" name="types[]" type="checkbox"
									 @checked(old('is_in_person', collect($program->types ?? [])->contains('in_person')))  value="in_person"
									 id="in-person">
						<label class="form-check-label" for="in-person"> @lang("En présentiel") </label>
					</div>
				</div>
				<div class="col-6">
					<div class="form-check form-check-inline">
						<input class="form-check-input" name="types[]" type="checkbox"
									 @checked(old('is_online',  collect($program->types ?? [])->contains('is_online'))) value="online"
									 id="online">
						<label class="form-check-label" for="online"> @lang("En ligne") </label>
					</div>
				</div>
			</div>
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
		initTypeAheadInput('room', @json($rooms->toArray()));
	</script>
@endsection
