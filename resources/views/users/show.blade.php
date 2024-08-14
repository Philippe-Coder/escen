@extends('base', [
	'title' => __("Détails d'un utilisateur"),
	'page_name' => __("Détails d'un utilisateur"),
	'breadcrumbs' => [
				[
			'text' => __('Utilisateurs'),
			'url' => route('users.verified')
    ],
		__('Détails')
	]
])

@section('content')
@endsection