@extends('base', [
	'title' => __('Ajouter une Star'),
	'page_name' => __('Ajouter une Star'),
	'breadcrumbs' => [
				[
			'text' =>'STARS',
			'url' => route('stars.index')
    ],
		__('Ajouter')
	]
])

@section('content')
		@include('stars._form', ['action' => route('stars.store')])
@endsection
