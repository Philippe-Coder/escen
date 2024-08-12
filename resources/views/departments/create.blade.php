@extends('base', [
	'title' => __('Ajouter un département'),
	'page_name' => __('Ajouter un département'),
	'breadcrumbs' => [
				[
			'text' =>__('Départements'),
			'url' => route('departments.index')
    ],
		__('Ajouter')
	]
])

@section('content')
	<div class="card">
		@include('departments._form', ['action' => route('departments.store')])
	</div>
@endsection