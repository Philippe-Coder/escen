@extends('base', [
	'title' => __('Modifier un STAR(e)'),
	'page_name' => __('Modifier un STAR(e)'),
	'breadcrumbs' => [
		[
			'text' => 'STARS',
			'url' => route('stars.index')
		],
		$star->getFullName(),
		__('Modifier')
	]
])

@section('content')
	@include('stars._form', [
	'action' => route('stars.update', $star),
	'method' => true,
	])
@endsection
