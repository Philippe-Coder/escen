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

		{{--		<div class="form-group col-12" id="je-suis-pouf">
					<x-forms.label :content="__('Portée du programme')" for="scope_type"/>
					<select class="form-control" id="scopes" name="scope_type">
						@foreach($parentables as $parentable)
							<option value="{{$parentable->id}}" data-type{{$parentable->type}}>{{ $parentable->name }}</option>
						@endforeach
					</select>
					<x-forms.error key="scope_type"/>
				</div>--}}

		<div class="form-group col-12">
			<x-forms.label content="With remove button" for="ok"/>
			<select
				class="form-control"
				name="choices-multiple-remove-button"
				id="choices-multiple-remove-button"
				multiple
			>
				{{--@foreach($parentables as $parentable)
					<option value="{{$parentable->id}}" data-type{{$parentable->type}}>
						{{ $parentable->name }} ({{ $parentable->shortType }})
					</option>
				@endforeach--}}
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
		{{--		<div class="form-group">
					<x-forms.label :content="__('Les images de couverture de l\'activité')" for="images"/>
					<input class="form-control" multiple name="images[]" type="file" accept="images/*" id="images">
					<x-forms.error key="images"/>
				</div>--}}

	</div>
	<div class="card-footer text-end">
		<button class="btn btn-primary">
			{{ __('Enregistrer') }}
		</button>
	</div>
</form>

@section('script')
	<script>
		let multipleCancelButton = new Choices('#choices-multiple-remove-button', {
			removeItemButton: true
		});

		let parentables = [];
		let departmentsElementsInput = document.getElementById('departments');
		let impactFamiliesElementsInput = document.getElementById('impactFamilies');

		let departmentsElements = [];
		let impactFamiliesElements = [];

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
			// console.log('multipleCancelButton.getValue(): ', multipleCancelButton.getValue())
			/*console.log('id: ', event.detail.id);
			console.log('value: ', event.detail.value);
			console.log('label: ', event.detail.label);
			console.log('customProperties: ', event.detail.customProperties);
			console.log('groupValue: ', event.detail.groupValue);*/

			departmentsElements = [];
			impactFamiliesElements = [];

			multipleCancelButton.getValue().forEach(element => {
				if (element.customProperties.type === 'departments') {
					departmentsElements.push(element.value);
				} else if (element.customProperties.type === 'impact_Families') {
					impactFamiliesElements.push(element.value);
				}
			});

			console.log('departments: ', departmentsElements)
			console.log('departmentsElements: ', departmentsElements.join(','))
			impactFamiliesElementsInput.value = impactFamiliesElements.join(',');
			departmentsElementsInput.value = departmentsElements.join(',');

			console.log('impactFamiliesElementsInput: ', impactFamiliesElementsInput.value);
			console.log('departmentsElements: ', departmentsElements.value);
		})

		const newLocation = () => {
			console.log("Ok, c'est bon")
		};

		initTypeAheadInput('location', @json($locations), newLocation);
		initTypeAheadInput('name', @json($oldNames));

		const scopesTypesSelect = document.getElementById('scopes');
		const scopesUrl = '{{ url("activities/get-scopes/{default}") }}';
		const defaultScope = '{{ActivityScopesEnum::CHURCH}}';

		let data = [];

		const availableScopesSelect = document.getElementById('scope_id');
		const initOption = document.createElement('option');

		initOption.text = "Choisissez une portée";
		initOption.setAttribute('id', 'init-option');
		availableScopesSelect.append(initOption);

		function addScopes() {
			cleanOptions();
			availableScopesSelect.value = null;
			data.forEach(scope => addScope(scope));
		}

		function cleanOptions() {
			[...availableScopesSelect.options].forEach(option => {
				availableScopesSelect.removeChild(option);
			});
		}

		function addScope(scope) {
			console.log('scopes: ', scope)
			let option = document.createElement('option');
			option.setAttribute('value', scope.slug);
			option.innerText = scope.name;
			availableScopesSelect.appendChild(option);
		}

		const getScopes = scopeType => {
			console.log('scopeType: ', scopesUrl.replace(defaultScope, scopeType))
			$.get(scopesUrl.replace('{default}', scopeType)).then(response => {
				data = response.data;
				console.log('data: ', data);
				addScopes()
			}).catch((error) => {
				showToast(error, 'danger')
			});
		}

		new Choices(scopesTypesSelect).passedElement.element.addEventListener('choice', (event) => {
			if (event.detail.choice.value !== "Toute l'église") {
				document.getElementById('je-suis-pouf').classList.add("col-md-6");
				document.getElementById('scope_id_form_group').style.display = 'block';
				scopesTypesSelect.value ? getScopes(event.detail.choice.value) : availableScopesSelect.append(initOption);
			} else {
				scopesTypesSelect.classList.remove("col-md-6");
				document.getElementById('je-suis-pouf').classList.remove("col-md-6");
				document.getElementById('scope_id_form_group').style.display = 'none';
			}
		});
	</script>
@endsection
