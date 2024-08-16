@extends('base', [
	'title' => __ ('Ajouter un programme'),
	'page_name' => __ ('Ajouter un programme'),
	'breadcrumbs' => [
				[
			'text' =>__ ('Programmes'),
			'url' => route('programs.index')
    ],
		__ ('Ajouter')
	]
])

@section('content')
	<div class="card">
		@include('programs._form', ['action' => route('programs.store')])
	</div>
@endsection
