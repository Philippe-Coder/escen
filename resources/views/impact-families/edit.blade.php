@extends('base', [
	'title' => __('Modifier un département'),
	'page_name' => __('Modifier un département'),
	'breadcrumbs' => [
		[
			'text' => __('Départements'),
			'url' => route('departments.index')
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
