@extends('base', [
	'title' => __("Modifier une famille d'impact"),
	'page_name' => __("Modifier une famille d'impact"),
	'breadcrumbs' => [
		[
			'text' => __("Familles d'Impact"),
			'url' => route('impact-families.index')
		],
		$impactFamily->name,
		__('Modifier')
	]
])

@section('content')
	@include('impact-families._form', [
	'action' => route('impact-families.update', $impactFamily),
	'method' => true,
	])
@endsection
