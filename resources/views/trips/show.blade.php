@extends('base', [
	'title' => __('Liste des trajets'),
	'page_name' => __('Liste des trajets'),
	'breadcrumbs' => [
		[
			'text' => __('Trajets'),
			'url' => route('trips.index')
		],
		__('Liste')
	]
])


@section('content')

@endsection
