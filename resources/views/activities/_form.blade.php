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

		<input type="hidden" name="departments[]" id="departments"
					 value="@foreach($activity->departments as $department){{$department->id . ($loop->last ? '':',')}}@endforeach"
		>
		<input type="hidden" name="impactFamilies[]" id="impactFamilies"
					 value="@foreach($activity->impactFamilies as $impactFamily){{$impactFamily->id . ($loop->last ? '':',')}}@endforeach"
		>
		<input type="hidden" name="churches[]" id="churches"
					 value="@foreach($activity->churches as $church){{$church->id . ($loop->last ? '':',')}}@endforeach"
		>

		<div class="form-group col-md-6">
			<x-forms.label :content="__('Le nom de l\'activité')" for="name"/>
			<input class="form-control" name="name" id="name" placeholder="{{ __('Le nom de l\'activité') }}"
						 value="{{ old('name', $activity->name) }}">
			<x-forms.error key="name"/>
		</div>

		<div class="form-group col-md-6">
			<x-forms.label :content="__('Description de l\'activité')" for="content"/>
			<textarea class="form-control" name="content" id="content" placeholder="{{ __('') }}"
			>{{old('content', $activity->content)}}</textarea>
			<x-forms.error key="content"/>
		</div>

{{--		@dd(old('program', $activity->program_id ?? $defaultProgram), $programs->pluck('id'))--}}
		<div class="form-group col-md-6">
			<x-forms.label :content="__('Programme')" for="program"/>
			<select class="form-control" data-trigger id="program" name="program">
				@forelse($programs as $program)
					<option
						value="{{ $program->id }}" @selected(old('program', $defaultProgram) === $program->id)>{{ $program->name }}</option>
				@empty
					<option value>{{ __("Aucun programme n'a encore été enregistré") }}</option>
				@endforelse
				<option @selected(!old('program', $defaultProgram))>@lang('Sélectionner un programme')</option>
			</select>
			<x-forms.error key="program"/>
		</div>

		<div class="form-group col-md-3">
			<x-forms.label :content="__('Date et heure de début de l\'activité')" for="date"/>
			<input class="form-control" type="datetime-local" name="date" id="date"
						 value="{{ old('date', $activity->date?->format('Y-m-d H:i') ?? $defaultStartHour) }}">
			<x-forms.error key="date"/>
		</div>

		<div class="form-group col-md-3">
			<x-forms.label :content="__('Date et heure de fin de l\'activité')" for="end-datetime"/>
			<input class="form-control" type="datetime-local" name="end_datetime" id="end-datetime"
						 value="{{ old('end_datetime', $activity->end_datetime?->format('Y-m-d H:i') ?? $defaultEndHour) }}">
			<x-forms.error key="date"/>
		</div>

		<div class="form-group col-lg-8">
			<x-forms.label :content="__('Sélectionnez les portés de l\'activité')" for="activity-scopes" :required="0"/>
			<select class="form-control" name="activity_scopes" id="activity-scopes" multiple>
				@if($activity->departments->isEmpty() && $activity->impactFamilies->isEmpty())
					<option value="{{ $activity->church_id }}" selected>{{ $activity->church?->name }}</option>
				@endif
				@foreach($activity->extractDepartments()->get() as $department)
					<option value="{{ $department->id }}" selected>{{ $department->name }}</option>
				@endforeach
				@foreach($activity->extractImpactFamilies()->get() as $impactFamily)
					<option value="{{ $impactFamily->id }}" selected>{{ $impactFamily->name }}</option>
				@endforeach
			</select>
		</div>

		<div class="form-group col-lg-4">
			<x-forms.label :content="__('Type')" for="activity-type"/>
			<div class="col-12 row">
				<div class="col-6">
					<div class="form-check form-check-inline">
						<input class="form-check-input" name="types[]" type="checkbox"
									 @checked(old('is_in_person', $activity->is_in_person ?? $defaultInPerson))  value="in_person" id="in-person">
						<label class="form-check-label" for="in-person"> @lang("En présentiel") </label>
					</div>
				</div>
				<div class="col-6">
					<div class="form-check form-check-inline">
						<input class="form-check-input" name="types[]" type="checkbox"
									 @checked(old('is_online', $activity->is_online ?? $defaultOnline)) value="online" id="online">
						<label class="form-check-label" for="online"> @lang("En ligne") </label>
					</div>
				</div>
			</div>
		</div>

		<div class="form-group col-md-4">
			<x-forms.label :content="__('Salle')" for="room"/>
			<input class="form-control" name="room" id="room" value="{{ old('room', $defaultRoom) }}">
			<x-forms.error key="room"/>
		</div>

		<div class="form-group col-md-4">
			<x-forms.label :content="__('Lieu de tenu l\'activité')" for="location"/>
			<input class="form-control" name="location" id="location"
						 value="{{ old('location', $activity->location?->name) }}">
			<x-forms.error key="location"/>
		</div>

		<div class="form-group col-md-4">
			<x-forms.label :content="__('Coordonnées géographiques')" for="coordinates"/>
			<input class="form-control" name="coordinates" id="coordinates"
						 placeholder="{{ '6.171598808800354, 1.2422105821721958' }}"
						 value="{{ old('coordinates', $activity->location?->coordinates) }}">
			<x-forms.error key="coordinates"/>
		</div>

		<div class="form-group col-md-4">
			<x-forms.label :content="__('Lien Youtube de l\'activité')" for="youtube" required="0"/>
			<div class="input-group">
				<input type="text" name="youtube" id="youtube" class="form-control" aria-label="youtube"
							 aria-describedby="youtube" value="{{ $link = $activity->youtube }}">
				@if($link)
					<span class="input-group-text cursor-pointer" id="youtube">
							<x-blank-link :route="$link" blank class="ph-duotone ph-youtube-logo"/>
						</span>
				@endif
			</div>
		</div>

		<div class="form-group col-md-4">
			<x-forms.label :content="__('Lien Facebook de l\'activité')" for="facebook" required="0"/>
			<div class="input-group">
				<input type="text" name="facebook" id="facebook" class="form-control" aria-label="facebook"
							 aria-describedby="facebook" value="{{ $link =$activity->facebook }}">
				@if($link)
					<span class="input-group-text 'cursor-pointer" id="facebook"
								onclick="window.location.href = '{{$activity->facebook}}'">
							<x-blank-link :route="$link" blank class="ph-duotone ph-facebook-logo"/>
					</span>
				@endif
			</div>
		</div>

		<div class="form-group col-md-4">
			<x-forms.label :content="__('Lien Instagram de l\'activité')" for="instagram" required="0"/>
			<div class="input-group">
				<input type="text" name="instagram" id="instagram" class="form-control" aria-label="instagram"
							 aria-describedby="instagram" value="{{ $link = $activity->instagram }}">
				@if($link)
					<span class="input-group-text cursor-pointer" id="instagram">
							<x-blank-link :route="$link" blank class="ph-duotone ph-instagram-logo"/>
						</span>
				@endif
			</div>
		</div>
{{--		@dump(Storage::url($activity->image?->image_path ?? ''))--}}
		<div class="form-group col-md-12">
			<x-forms.label :content="__('Image')" for="image" required="0"/>
			<div class="input-group">
				<div class="input-group">
					<input type="file" name="image" id="image" class="form-control" accept="image/*">
					<span class="input-group-text" id="image-preview-button"
								data-lightbox="{{ Storage::url($activity->image?->image_path ?? '') }}"
					>
						<i class="fa fa-eye" id="light-box-icon" data-lightbox="{{ Storage::url($activity->image?->image_path ?? '') }}"></i>
					</span>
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
@include('partials._light-box-modal')

@section('script')
	<script src="{{ asset('assets/js/plugins/ckeditor/classic/ckeditor.js') }}"></script>
	<script src="{{ asset('assets/js/plugins/ckeditor/classic/lang/fr.js') }}"></script>
	<script>
		document.getElementById('image').addEventListener('change', event => {
			console.log('event: ', event);
			const [file] = event.target.files
			if (file) {
				document.getElementById('image-preview-button').setAttribute('data-lightbox', URL.createObjectURL(file))
			}
		});

		var lightboxModal = new bootstrap.Modal(document.getElementById('lightboxModal'));
		var elem = document.querySelectorAll('[data-lightbox]');
		for (var j = 0; j < elem.length; j++) {
			elem[j].addEventListener('click', function () {
				var images_path = event.target;
				if (images_path.tagName == 'DIV') {
					images_path = images_path.parentNode;
				}
				if (images_path.tagName == 'I') {
					images_path.parentNode.parentNode;
				}
				var recipient = document.getElementById("light-box-icon");

				var image = document.getElementById('light-box-displayer');
				if (recipient === null) {
					notify('Oups', '{{__("Aucune image n'a été trouvée")}}', 'warning', '{{asset("assets/images/notification/warning.png")}}');
					return;
				}
				image.setAttribute('src', recipient.getAttribute("data-lightbox"));
				lightboxModal.show();
			});
		}

		function removeClassByPrefix(node, prefix) {
			for (let i = 0; i < node.classList.length; i++) {
				let value = node.classList[i];
				if (value.startsWith(prefix)) {
					node.classList.remove(value);
				}
			}
		}

		ClassicEditor.create(document.querySelector('#content'), {
			language: '{{ app()->getLocale() }}',
			removePlugins: ['MediaEmbed', 'EasyImage', 'ImageUpload', 'CKFinder', 'Table', 'TableToolbar'],
			toolbar: {
				items: [
					'heading', '|',
					'undo', 'redo',
					'bold', 'italic', 'link', '|',
					'bulletedList', 'numberedList', '|',
					'blockQuote', '|',
				]
			}
		}).catch((error) => {
			console.error(error);
		});



		{{--		@include('partials._light-box-script')--}}
	</script>
	<script>
		let multipleCancelButton = new Choices('#activity-scopes', {
			removeItemButton: true
		});

		let parentables = [];
		let departmentsElementsInput = document.getElementById('departments');
		let impactFamiliesElementsInput = document.getElementById('impactFamilies');
		let churchesElementsInput = document.getElementById('churches');

		function loadParentables() {
			$.get('{{url('activities/parentables')}}')
				.then(response => {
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
				} else if (element.customProperties.type === 'churches') {
					churchesElements.push(element.value);
				}
			});

			impactFamiliesElementsInput.value = impactFamiliesElements.join(',');
			departmentsElementsInput.value = departmentsElements.join(',');
			churchesElementsInput.value = churchesElements.join(',');
		});

		initTypeAheadInput('location', @json($locations));
		initTypeAheadInput('name', @json($oldNames));
		initTypeAheadInput('room', @json($rooms));
	</script>
@endsection
