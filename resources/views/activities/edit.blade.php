@extends('base', [
	'title' => __("Modifier une activité"),
	'page_name' => __("Modifier une activité"),
	'breadcrumbs' => [
		[
			'text' => __('Activités'),
			'url' => route('activities.index')
		],
		$activity->name,
		__('Modifier')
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
