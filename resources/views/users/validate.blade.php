@extends('base', [
	'title' => __('Liste des programmes'),
	'page_name' => __('Liste des programmes'),
	'breadcrumbs' => [
		__('Programmes'),
		__('Liste')
	]
])


@section('content')
	@dd($users)
@endsection
