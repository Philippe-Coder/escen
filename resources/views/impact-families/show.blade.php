@extends('base', [
	'title' => __("Détails d'une Familles d'Impact"),
	'page_name' => __("Détails d'une Familles d'Impact"),
	'breadcrumbs' => [
		__('Activités') => [
			'url' => route('impact-families.index'),
			'text' => __("Familles d'Impact")
		],
		$impactFamily->name,
		__('Détails')
	]
])

@section('content')
  <div class="card">
    <div class="card-header text-end">
      <a href="{{ route('departments.edit', $impactFamily) }}" class="btn btn-primary">
        @lang("Modifier")
      </a>

      <button class="btn btn-danger" onclick="showDeleteModal('{{ route('departments.destroy', $impactFamily) }}')">
        @lang("Supprimer")
      </button>
    </div>
    <div class="card-body">
      <div class="form-group">
        <x-forms.label :content="__('Nom du département')" for="name" required="0"/>
        <input class="form-control" name="name" id="name" placeholder="{{ __('') }}"
               value="{{ ( $impactFamily->name) }}" readonly>
        <x-forms.error key="name"/>
      </div>

      <div class="form-group">
        <x-forms.label :content="__('Responsable du département')" for="responsable" required="0"/>
        <input class="form-control" name="responsable" id="responsable"
               value="{{ ($impactFamily->leader?->getFullName()) }}" readonly>
        <x-forms.error key="responsable"/>
      </div>
      <h5>@lang("Liste des membres")</h5>
      <hr>
      <div class="accordion accordion-flush mt-3" id="activities-accordion">
        <div class="accordion-item">
          <h2 class="accordion-header" id="flush-heading--admins">
            <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse"
                    data-bs-target="#flush-collapse--admins" aria-expanded="false"
                    aria-controls="flush-collapse--admins">
              {{__("Stars")}}
            </button>
          </h2>
          <div id="flush-collapse--admins" class="accordion-collapse collapse"
               aria-labelledby="flush-heading---admins"
               data-bs-parent="#activities-accordion">
            <div class="table-responsive table-hover">
              <table class="table mb-0">
                <thead hidden="">
                <tr>
                  <th>MEMBER</th>
                  <th class="text-end">STATUS</th>
                  <th></th>
                </tr>
                </thead>
                <tbody>
                @forelse($impactFamily->adminMembers as $member)
                  <tr>
                    <td>
                      <div class="row">
                        <div class="col">
                          <h5 class="mb-0">{{$member->getFullName()}}</h5>
                          <p class="text-muted f-12 mb-0">{{ $member->email }}</p>
                        </div>
                      </div>
                    </td>
                    <td class="text-end">
                      <a href="{{ route('stars.show', $member) }}" class="avtar avtar-s btn-link-secondary">
                        <i class="ti ti-external-link f-18"></i>
                      </a>
                    </td>
                  </tr>
                @empty
                  <x-empty-table :content="__('Aucun Star ne se revendique de cette famille d\'impact')"/>
                @endforelse
                </tbody>
              </table>
            </div>
          </div>
        </div>
        <div class="accordion-item">
          <h2 class="accordion-header" id="flush-heading-app-users">
            <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse"
                    data-bs-target="#flush-collapse-app-users" aria-expanded="false"
                    aria-controls="flush-collapse-app-users">
              {{__("Utilisateurs de l'application mobile")}}
            </button>
          </h2>
          <div id="flush-collapse-app-users" class="accordion-collapse collapse"
               aria-labelledby="flush-heading--app-users"
               data-bs-parent="#activities-accordion">
            <div class="table-responsive table-hover">
              <table class="table mb-0">
                <thead hidden="">
                <tr>
                  <th>MEMBER</th>
                  <th class="text-end">STATUS</th>
                  <th></th>
                </tr>
                </thead>
                <tbody>
                @forelse($impactFamily->userMembers as $member)
                  <tr>
                    <td>
                      <div class="row">
                        <div class="col">
                          <h5 class="mb-0">{{$member->getFullName()}}</h5>
                          <p class="text-muted f-12 mb-0">{{ $member->email }}</p>
                        </div>
                      </div>
                    </td>
                    <td class="text-end">
                      <a href="{{ route('app-users.show', $member) }}" class="avtar avtar-s btn-link-secondary">
                        <i class="ti ti-external-link f-18"></i>
                      </a>
                    </td>
                  </tr>
                @empty
                  <x-empty-table :content="__('Aucun utilisateur ne se revendique de cette famille d\'impact')"/>
                @endforelse
								</tbody>
							</table>
						</div>
					</div>
				</div>
			</div>
		</div>
	</div>

@endsection
