@extends('base', [
	'title' => __("Détails d'un utilisateur"),
	'page_name' => __("Détails d'un utilisateur"),
	'breadcrumbs' => [
        __("Utilisateurs") => [
			'text' => __('Utilisateurs'),
			'url' => route('users.verified')
    ],
		__('Détails')
	]
])

@section('content')

	<div class="card ">
hi
	</div>

@endsection