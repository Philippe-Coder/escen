@php use App\Enums\ActivityScopesEnum; @endphp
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
	<div class="card-body row">

		<input type="hidden" name="departments[]" id="departments">
		<input type="hidden" name="impactFamilies[]" id="impactFamilies">
		<input type="hidden" name="churches[]" id="churches">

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

		<div class="form-group col-12">
			<x-forms.label :content="__('Sélectionnez les portés de l\'activité')" for="activity-scopes"/>
			<select
				class="form-control"
				name="activity_scopes"
				id="activity-scopes"
				multiple
			>
			</select>
		</div>

		<div class="form-group col-md-6" style="display: none" id="scope_id_form_group">
			<x-forms.label for="scope_id" content="Membres concernés"/>
			<select class="form-control" name="scope_id" id="scope_id">
			</select>
			<x-forms.error key="scope_id"/>
		</div>

		<div class="form-group">
			<x-forms.label :content="__('Date et heure de tenue de l\'activité')" for="date"/>
			<input class="form-control" type="datetime-local" name="date" id="date"
						 value="{{ old('date', $activity->date?->format('Y-m-d H:i')) }}">
			<x-forms.error key="date"/>
		</div>

		<div class="form-group col-md-6">
			<x-forms.label :content="__('Lieu de tenu l\'activité')" for="location"/>
			<input class="form-control" name="location" id="location" placeholder="{{ __('') }}"
						 value="{{ old('location', $activity->location?->name) }}">
			<x-forms.error key="location"/>
		</div>

		<div class="form-group col-md-6">
			<x-forms.label :content="__('Coordonnées géographiques')" for="coordinates"/>
			<input class="form-control" name="coordinates" id="coordinates"
						 placeholder="{{ __('6.171598808800354, 1.2422105821721958') }}"
						 value="{{ old('coordinates') }}">
			<x-forms.error key="coordinates"/>
		</div>

		<div class="form-group">
			<x-forms.label :content="__('Lien Youtube de l\'activité')" for="youtube" required="0"/>
			<input class="form-control" name="youtube" id="youtube" placeholder="{{ __('') }}"
						 type="text" value="{{ old('youtube', $activity->youtube) }}">
			<x-forms.error key="youtube"/>
		</div>

		<div class="form-group">
			<x-forms.label :content="__('Lien Facebook de l\'activité')" for="facebook" required="0"/>
			<input class="form-control" name="facebook" id="facebook" placeholder="{{ __('') }}"
						 type="text" value="{{ old('facebook', $activity->facebook) }}">
			<x-forms.error key="facebook"/>
		</div>

		<div class="form-group">
			<x-forms.label :content="__('Lien Instagram de l\'activité')" for="instagram" required="0"/>
			<input class="form-control" name="instagram" id="instagram" placeholder="{{ __('') }}"
						 type="text" value="{{ old('instagram', $activity->instagram) }}">
			<x-forms.error key="instagram"/>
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
		let multipleCancelButton = new Choices('#activity-scopes', {
			removeItemButton: true
		});

		let parentables = [];
		let departmentsElementsInput = document.getElementById('departments');
		let impactFamiliesElementsInput = document.getElementById('impactFamilies');
		let churchesElementsInput = document.getElementById('churches');

		function loadParentables() {
			$.get('{{route('activities.get-parentables')}}')
				.then(response => {
					console.log('response.data: ', response.data)
					response.data.forEach(parent => {
						parentables.push({
							value: parent.id,
							label: `${parent.name} (${parent.shortType})`,
							customProperties: {
								type: parent.type
							}
						})
					});
				}).then(() => {
				multipleCancelButton.setChoices(parentables, 'value', 'label', true);
			}).catch(error => console.log('error: ', error))
		}

		loadParentables();

		multipleCancelButton.passedElement.element.addEventListener('change', () => {

			let departmentsElements = [];
			let impactFamiliesElements = [];
			let churchesElements = [];

			multipleCancelButton.getValue().forEach(element => {
				if (element.customProperties.type === 'departments') {
					departmentsElements.push(element.value);
				} else if (element.customProperties.type === 'impact_Families') {
					impactFamiliesElements.push(element.value);
				} else if(element.customProperties.type === 'churches'){
					churchesElements.push(element.value);
				}
			});

			impactFamiliesElementsInput.value = impactFamiliesElements.join(',');
			departmentsElementsInput.value = departmentsElements.join(',');
			churchesElementsInput.value = churchesElements.join(',');
		});

		initTypeAheadInput('location', @json($locations));
		initTypeAheadInput('name', @json($oldNames));
	</script>
@endsection
