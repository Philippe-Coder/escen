@extends('base', [
	'title' => 'Modifier un STAR',
	'page_name' => 'Modifier un STAR',
	'breadcrumbs' => [
		[
			'text' => 'STARs',
			'url' => route('stars.index')
		],
		$star->getFullName(),
		'Modifier'
	]
])

@section('content')
		@include('stars._form', [
		'action' => route('stars.update', $star),
		'method' => true,
		])
@endsection
