@extends('base', [
    'title' => __("Conditions générales d'utilisation"),
    'page_name' => __("Conditions générales d'utilisation"),
    'breadcrumbs' => [__("CGU"),],
])
@section('content')
	<div class="card">
		<div class="card-header text-end">
			<a href="{{ route("cgu.edit") }}" class="btn btn-primary">@lang("Éditer")</a>
		</div>
		<div class="card-body">
			<div type="text" id="" class="form-control" readonly>{!! $cgu !!}</div>
		</div>
		<div class="card-footer text-end">
			<a href="{{ route("cgu.edit") }}" class="btn btn-primary">@lang("Éditer")</a>
		</div>
	</div>
@endsection
