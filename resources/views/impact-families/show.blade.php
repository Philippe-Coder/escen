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
    </div>
</div>

@endsection