@extends('base', [
	'title' => __('Modifier une église'),
	'page_name' => __('Modifier une église'),
	'breadcrumbs' => [
		[
			'text' => __('Églises'),
			'url' => route('churches.index')
		],
		$church->name,
		__('Modifier')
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
