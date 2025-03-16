@extends('base', [
    'title' => __("Politique de suppression de compte"),
    'page_name' => __("Politique de suppression de compte"),
    'breadcrumbs' => [__("PSC"),],
])
@section('content')
	<div class="card">
		<div class="card-header text-end">
			<a href="{{ route("psc.edit") }}" class="btn btn-primary">@lang("Éditer")</a>
		</div>
		<div class="card-body">
			<div type="text" id="" class="form-control" readonly>{!! $psc !!}</div>
		</div>
		<div class="card-footer text-end">
			<a href="{{ route("psc.edit") }}" class="btn btn-primary">@lang("Éditer")</a>
		</div>
	</div>
@endsection
