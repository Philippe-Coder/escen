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
	<div class="col-12">
		<div class="row">
			@include('dashboard._trajets')
		</div>
	</div>
@endsection