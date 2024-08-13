@extends('base', [
	'title' => 'Ajouter un STAR',
	'page_name' => 'Ajouter un STAR',
	'breadcrumbs' => [
				[
			'text' =>'STARs',
			'url' => route('stars.index')
    ],
		'Ajouter'
	]
])

@section('content')
		@include('stars._form', ['action' => route('stars.store')])
@endsection
