@extends('base', [
    'title' => __("Politique de confidentialité"),
    'page_name' => __("Politique de confidentialité"),
    'breadcrumbs' => [__("Politique de confidentialité")],
])
@section('content')
	<div class="card">
		<div class="card-header text-end">
			<a href="{{ route("privacy_policy.edit") }}" class="btn btn-primary">@lang("Éditer")</a>
		</div>
		<div class="card-body">
			<div type="text" id="" class="form-control">{!! $privacy_policy !!}</div>
		</div>
		<div class="card-footer text-end">
			<a href="{{ route("privacy_policy.edit") }}" class="btn btn-primary">@lang("Éditer")</a>
		</div>
	</div>
@endsection
