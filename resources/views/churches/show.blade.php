@extends('base', [
	'title' => __("Détails d'une église"),
	'page_name' => __("Détails d'une église"),
	'breadcrumbs' => [
		__('Églises') => [
			'url' => route('churches.index'),
			'text' => __('Églises')
		],
		$church->name,
		__('Détails')
	]
])

@section('content')

<div class="card">
    <div class="card-header text-end">
        <a href="{{ route('churches.edit', $church) }}" class="btn btn-primary">
            {{ __('Modifier')}}
        </a>

        <button class="btn btn-danger" onclick="showDeleteModal('{{ route('churches.destroy', $church  ) }}')">
           {{ __('Supprimer')}}
        </button>
    </div>

    <div class="card-body">
        <div class="form-group">
            <x-forms.label :content="__('Nom de l\'église')" for="name" required="0"/>
			<input class="form-control" name="name" id="name" placeholder="ICC LOMÉ"
						 value="{{ ($church->name) }}"readonly> 
			<x-forms.error key="name"/>
        </div>

        <div class="form-group">
            <x-forms.label :content="__('Nom du Responsable')" for="name" required="0"/>
			<input class="form-control" name="name" id="name" placeholder="{{ __('') }}"
						 value="{{ ($church->responsable?->getFullName()) }}"readonly> 
			<x-forms.error key="name"/>
        </div>


    </div>
    
</div>
@endsection
