@extends('base', [
	'title' => __('Ajouter une STAR(e)(e)'),
	'page_name' => __('Ajouter une STAR(e)(e)'),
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
