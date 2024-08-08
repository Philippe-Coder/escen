@extends('base', [
	'title' => 'Ajouter un programme',
	'page_name' => 'Ajouter un programme',
	'breadcrumbs' => [
		'Programmes',
		'Ajouter'
	]
])

@section('content')
	<div class="card">
		@include('programs._form', ['action' => route('programs.store')])
	</div>
@endsection
