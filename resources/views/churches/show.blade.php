@extends('base', [
	'title' => __("Détails d'une église"),
	'page_name' => __("Détails d'une église"),
	'breadcrumbs' => [
		__('Eglises') => [
			'url' => route('churches.index'),
			'text' => __('Eglises')
		],
		$church->name,
		__('Détails')
	]
])

@section('content')

<div class="card">
    <div class="card-header text-end">
        <a href="{{ route('churches.edit', $church) }}" class="btn btn-primary">
            Modifier
        </a>

        <button class="btn btn-danger" onclick="showDeleteModal('{{ route('churches.destroy', $church  ) }}')">
            Supprimer
        </button>
    </div>

    <div class="card-body">
        <div class="form-group">
            <x-forms.label :content="__('Nom de l\'église')" for="name" required="0"/>
			<input class="form-control" name="name" id="name" placeholder="ICC LOMÉ"
						 value="{{ ($church->name) }}"readonly> 
			<x-forms.error key="name"/>
        </div>

        
    </div>
    
</div>
@endsection
