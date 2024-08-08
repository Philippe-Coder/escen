@extends('base', [
	'title' => 'Modifier un programme',
	'page_name' => 'Modifier un programme',
	'breadcrumbs' => [
		[
			'text' => 'Programmes',
			'url' => route('programs.index')
		],
		$program->name,
		'Modifier'
	]
])

@section('content')
	<div class="card">
		@include('programs._form', [
		'action' => route('programs.update', $program),
		'method' => true,
		])
	</div>
@endsection
