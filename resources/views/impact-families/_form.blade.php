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
		<div class="card-body row">
			<div class="form-group">
				<x-forms.label :content="__('Nom de la famille d\'impact')" for="name"/>
				<input class="form-control" name="name" id="name" value="{{ old('name', $impactFamily->name) }}">
				<x-forms.error key="name"/>
			</div>

			<div class="form-group col-md-6">
				<x-forms.label :content="__('Lieu de rencontre de la famille d\'impact')" for="location"/>
				<input class="form-control" name="location" id="location" value="{{ old('name', $impactFamily->location?->name) }}">
				<x-forms.error key="name"/>
			</div>

			<div class="form-group col-md-6">
				<x-forms.label :content="__('Coordonnées géographiques')" for="coordinates"/>
				<input class="form-control" name="coordinates" id="coordinates" placeholder="{{ __('6.171598808800354, 1.2422105821721958') }}"
							 value="{{ old('coordinates') }}">
				<x-forms.error key="coordinates"/>
			</div>

			<div class="form-group">
				<x-forms.label :content="__('Responsable')" for="leader" required="0"/>
				<select class="form-control" data-trigger name="leader" id="leader">
					<option value>{{__("Choisissez un responsable pour la famille d'impact")}}</option>
					@forelse($leaders as $leader)
						<option value="{{ $leader->id }}" @selected(old('leader', $impactFamily->admin_id) === $leader->id)>
							{{ $leader->getFullName() }}
						</option>
					@empty
						<option>{{__("Aucune STARS n'a encore été enregistré")}}</option>
					@endforelse
				</select>
			</div>

		</div>
		<div class="card-footer text-end">
			<button class="btn btn-primary">
				{{ __('Enregistrer') }}
			</button>
		</div>
	</form>
</div>

@section('script')
	<script>
		initTypeAheadInput('location', @json($locations));
	</script>
@endsection
