@extends('base', [
	'title' => 'Ajouter une église',
	'page_name' => 'Ajouter une église',
	'breadcrumbs' => [
				[
			'text' =>'Églises',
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
