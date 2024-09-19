@extends('base', [
	'title' => __('Ajouter une activité'),
	'page_name' => __('Ajouter une activité'),
	'breadcrumbs' => [
				[
			'text' => __('Activités'),
			'url' => route('activities.index')
    ],
		__('Ajouter')
	]
])

@section('content')
	<div class="card">
		@include('activities._form', ['action' => route('activities.store')])
	</div>
@endsection
