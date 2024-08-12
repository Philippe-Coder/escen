@extends('base', [
	'title' => __('Modifier un département'),
	'page_name' => __('Modifier un département'),
	'breadcrumbs' => [
		[
			'text' => __('Départements'),
			'url' => route('departments.index')
		],
		$department->name,
		__('Modifier')
	]
])

@section('content')
	<div class="card">
		@include('departments._form', [
		'action' => route('departments.update', $department),
		'method' => true,
		])
	</div>
@endsection
