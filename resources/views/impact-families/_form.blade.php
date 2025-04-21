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
      <div class="form-group col-md-8">
        <x-forms.label :content="__('Nom de la famille d\'impact')" for="name"/>
        <input class="form-control" name="name" id="name" value="{{ old('name', $impactFamily->name) }}">
        <x-forms.error key="name" />
      </div>

			<div class="form-group col-md-4">
				<x-forms.label :content="__('Code de la famille d\'impact')" for="code"/>
				<input class="form-control" name="code" id="code" value="{{ old('code', $impactFamily->code) }}">
				<x-forms.error key="code" />
			</div>

      <div class="form-group col-md-6">
        <x-forms.label :content="__('Situation géographique du domicile')" for="location" required="0" />
        <input class="form-control" name="location" id="location"
          value="{{ old('location', $impactFamily->location?->name) }}">
        <x-forms.error key="name" />
      </div>

      <div class="form-group col-md-6">
        <x-forms.label :content="__('Coordonnées géographiques')" for="coordinates" required="0"  />
        <input class="form-control" name="coordinates" id="coordinates"
          placeholder="{{ __('6.171598808800354, 1.2422105821721958') }}"
          value="{{ old('coordinates', $impactFamily->location?->getLatitude() . ', ' . $impactFamily->location?->getLatitude()) }}">
        <x-forms.error key="coordinates" />
      </div>

      <div class="form-group col-md-4">
        <x-forms.label :content="__('Nom de l\'hôte')" for="host_name" required="0" />
        <input class="form-control" name="host_name" id="host_name" placeholder="{{ __("Nom de l'hôte") }}"
          value="{{ old('host_name', $impactFamily->host_name) }}">
        <x-forms.error key="host_name" />
      </div>

      <div class="form-group col-md-4">
        <x-forms.label :content="__('Numéro de téléphone de l\'hôte (avec indicatif)')" for="host_phone" required="0" />
        <input class="form-control" name="host_phone" id="host_phone"
          placeholder= "{{ __('Numéro de téléphone de l\'hôte') }}"
          value="{{ old('host_phone', $impactFamily->host_phone) }}">
        <x-forms.error key="host_phone" />
      </div>

      <div class="form-group col-md-4">
        <x-forms.label :content="__('Adresse mail de l\'hôte')" for="host_email" required="0" />
        <input class="form-control" name="host_email" id="host_email" placeholder="{{ __("Adresse mail de l'hôte") }}"
          value="{{ old('host_email', $impactFamily->host_email) }}">
        <x-forms.error key="host_email" />
      </div>

      <div class="form-group col-md-6 col-lg-4">
        <x-forms.label :content="__('Pilote')" for="leader" required="0" />
        <select class="form-control" data-trigger name="leader" id="leader">
          <option value>{{ __("Choisissez un pilote pour la famille d'impact") }}</option>
          @forelse($leaders as $leader)
            <option value="{{ $leader->id }}" @selected(old('leader', $impactFamily->admin_id) === $leader->id)>
              {{ $leader->getFullName() }}
            </option>
          @empty
            <option>{{ __("Aucune STARS n'a encore été enregistré") }}</option>
          @endforelse
        </select>
      </div>

      <div class="form-group col-lg-8">
				@php($oldCoPilots = collect(old('co_pilots', $impactFamily->coLeaderAdmins()->pluck('id'))))
        <x-forms.label :content="__('Co-pilote')" for="co_pilots" required="0" />
        <select class="form-control" data-trigger name="co_pilots[]" id="co_pilots" multiple>
          @forelse($coPilots as $leader)
            <option value="{{ $leader->id }}"
							@selected($oldCoPilots->contains($leader->id))
						>
              {{ $leader->getFullName() }}
            </option>
          @empty
            <option>{{ __("Aucune STARS n'a encore été enregistré") }}</option>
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

    let multipleCancelButton = new Choices('#activity-scopes', {
      removeItemButton: true
    });
  </script>
@endsection
