@extends('base', [
    'title' => __("Mentions légales"),
    'page_name' => __("Mentions légales"),
    'breadcrumbs' => [__("Mentions légales"), __("Éditer")],
])
@section('content')
	<div class="card">
		<form action="{{ route("legal_notices.update") }}" method="post">
			@csrf
			<div class="card-header text-end">
				<button type="submit" class="btn btn-primary">@lang("Enregistrer")</button>
			</div>
			<div class="card-body">
				<textarea id="legal_notices" name="legal_notices" class="tox-target">{!! old("legal_notices", $legalNotice) !!}</textarea>
			</div>
			<div class="card-footer text-end">
				<button class="btn btn-primary">@lang("Enregistrer")</button>
			</div>
		</form>
	</div>
@endsection

@section("script")
	<script src="{{ asset("assets/js/plugins/tinymce/tinymce.min.js") }}"></script>
	<script>
		tinymce.init({
			height: '400',
			selector: '#legal_notices',
			content_style: 'body { font-family: "Inter", sans-serif; }',
			menubar: false,
			toolbar: [
				'styleselect fontselect fontsizeselect',
				'undo redo | cut copy paste | bold italic | link image | alignleft aligncenter alignright alignjustify',
				'bullist numlist | outdent indent | blockquote subscript superscript | advlist | autolink | lists charmap | print preview |  code'
			],
			plugins: 'advlist autolink link image lists charmap print preview code'
		});
	</script>
@endsection
