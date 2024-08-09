@extends('base', [
	'title' => 'Modifier une église',
	'page_name' => 'Modifier une église',
	'breadcrumbs' => [
		[
			'text' => 'Églises',
			'url' => route('churches.index')
		],
		$church->name,
		'Modifier'
	]
])

@section('content')
	<div class="card">
		@include('churches._form', [
		'action' => route('churches.update', $church),
		'method' => true,
		])
	</div>
@endsection
