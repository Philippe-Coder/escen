@extends('base', [
	'title' => __("Ajouter une Famille d'Impact"),
	'page_name' => __("Ajouter une Famille d'Impact"),
	'breadcrumbs' => [
				[
			'text' =>__("Familles d'Impact"),
			'url' => route('impact-families.index')
    ],
		__('Ajouter')
	]
])

@section('content')
	@include('impact-families._form', ['action' => route('impact-families.store')])
@endsection
