@extends('base', [
	'title' => 'Ajouter un programme',
	'page_name' => 'Ajouter un programme',
	'breadcrumbs' => [
				[
			'text' =>'Programmes',
			'url' => route('churches.index')
    ],
		'Ajouter'
	]
])

@section('content')
	<div class="card">
		@include('churches._form', ['action' => route('churches.store')])
	</div>
@endsection
