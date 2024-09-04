@extends('base', [
	'title' => __("Détails d'un département"),
	'page_name' => __("Détails d'un département"),
	'breadcrumbs' => [
		__('Activités') => [
			'url' => route('departments.index'),
			'text' => __('Départements')
		],
		$department->name,
		__('Détails')
	]
])

@section('content')
<div class="card">
    <div class="card-header text-end">
        <a href="{{ route('departments.edit', $department) }}" class="btn btn-primary">
            Modifier
        </a>

        <button class="btn btn-danger" onclick="showDeleteModal('{{ route('departments.destroy', $department  ) }}')">
            Supprimer
        </button>
    </div>
    <div class="card-body">
        <div class="form-group">
            <x-forms.label :content="__('Nom du département')" for="name" required="0"/>
            <input class="form-control" name="name" id="name" placeholder="{{ __('') }}"
                         value="{{ ( $department->name) }}" readonly>
            <x-forms.error key="name"/>
        </div>

        <div class="form-group">
            <x-forms.label :content="__('Responsable du département')" for="responsable" required="0"/>
            <input class="form-control" name="responsable" id="responsable"
                        value="{{ ($department->admin?->getFullName()) }}" readonly>
            <x-forms.error key="responsable"/>           
        </div>

        <h5>@lang("Liste des Stars")</h5>
        <hr>
        @if($department->stars->isNotEmpty())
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
                    @forelse($department->stars as $star)
                    <tr>
                        <td>
                            <div class="row">
                                <div class="col">
                                    <h5 class="mb-0">{{ $star->getFullName() }}</h5>
                                    <p class="text-muted f-12 mb-0">{{ $star->email }}</p>
                                </div>
                            </div>
                        </td> 
                        <td class="text-end">
                            <a href="{{ route('stars.show', $star) }}" class="avtar avtar-s btn-link-secondary">
                              <i class="ti ti-external-link f-18"></i>
                            </a>
                          </td>
                        </tr>
                        @empty
                        <x-empty-table/>
                    @endforelse
                    </tbody>
                </table>
                @else
                <x-empty-list/>
            </div>
        </div>   
            </div>
        </div>  
        @endif 

        @endsection