@extends('base', [
    'title' => __("Mentions légales"),
    'page_name' => __("Mentions légales"),
    'breadcrumbs' => [__("Mentions légales"),],
])
@section('content')
	<div class="card">
		<div class="card-header text-end">
			<a href="{{ route("legal_notices.edit") }}" class="btn btn-primary">@lang("Éditer")</a>
		</div>
		<div class="card-body">
			<div type="text" id="" class="form-control">{!! $legalNotice !!}</div>
		</div>
		<div class="card-footer text-end">
			<a href="{{ route("legal_notices.edit") }}" class="btn btn-primary">@lang("Éditer")</a>
		</div>
	</div>
@endsection
