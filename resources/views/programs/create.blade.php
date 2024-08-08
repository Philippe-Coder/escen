@extends('base', [
	'title' => 'Ajouter un programme',
	'page_name' => 'Ajouter un programme',
	'breadcrumbs' => [
				[
			'text' =>'Programmes',
			'url' => route('programs.index')
    ],
		'Ajouter'
	]
])

@section('content')
	<div class="card">
		@include('programs._form', ['action' => route('programs.store')])
	</div>
@endsection
