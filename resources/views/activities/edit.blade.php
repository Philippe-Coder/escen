@extends('base', [
	'title' => 'Modifier un programme',
	'page_name' => 'Modifier un programme',
	'breadcrumbs' => [
		[
			'text' => 'Programmes',
			'url' => route('activities.index')
		],
		$activity->name,
		'Modifier'
	]
])

@section('content')
	<div class="card">
		@include('activities._form', [
		'action' => route('activities.update', $activity),
		'method' => true,
		])
	</div>
@endsection
