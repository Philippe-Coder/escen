@extends('base', [
	'title' => __('Ajouter une église'),
	'page_name' => __('Ajouter une église'),
	'breadcrumbs' => [
				[
			'text' =>__('Églises'),
			'url' => route('churches.index')
    ],
		__('Ajouter')
	]
])

@section('content')
	<div class="card">
		@include('churches._form', ['action' => route('churches.store')])
	</div>
@endsection
