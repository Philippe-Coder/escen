@extends('base', [
	'title' => __("Détails d'un programme"),
	'page_name' => __("Détails d'un programme"),
	'breadcrumbs' => [
		__('Activités') => [
			'url' => route('programs.index'),
			'text' => __('Programme')
		],
		$program->name,
		__('Détails')
	]
])

@section('content')
<div class="card">
    <div class="card-header text-end">
        <a href="{{ route('programs.edit', $program) }}" class="btn btn-primary">
            Modifier
        </a>

        <button class="btn btn-danger" onclick="showDeleteModal('{{ route('programs.destroy', $program  ) }}')">
            Supprimer
        </button>
    </div>
    <div class="card-body">
        <div class="form-group">
            <x-forms.label :content="__('Nom du programme')" for="name" required="0"/>
            <input class="form-control" name="name" id="name" placeholder="{{ __('') }}"
                         value="{{ ( $program->name) }}" readonly>
            <x-forms.error key="name"/>
        </div>

        <div class="form-group">
            <x-forms.label :content="__('Thème du programme')" for="theme" required="0"/>
            <input class="form-control" name="theme" id="theme"
                        value="{{ ($program->theme) }}" readonly>
            <x-forms.error key="theme"/>           
        </div>

        <div class="form-group">
            <x-forms.label :content="__('Type du programme')" for="type" required="0"/>
            <input class="form-control" name="type" id="type"
                        value="{{ ($program->type?->value) }}" readonly>
            <x-forms.error key="type"/>           
        </div>

        <div class="form-group">
            <x-forms.label :content="__('Église')" for="church" required="0"/>
            <input class="form-control" name="church" id="church"
                        value="{{ ($program->church_id) }}" readonly>
            <x-forms.error key="church"/>           
        </div>
    </div>
</div>

@endsection