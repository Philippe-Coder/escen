@extends('base', [
    'title' => __("Politique de confidentialité"),
    'page_name' => __("Politique de confidentialité"),
    'breadcrumbs' => [__("Politique de confidentialité"), __("Éditer")],
])
@section('content')
	<div class="card">
		<form action="{{ route("privacy_policy.update") }}" method="post">
			@csrf
			<div class="card-header text-end">
				<button type="submit" class="btn btn-primary">@lang("Enregistrer")</button>
			</div>
			<div class="card-body">
				<textarea id="privacy_policy" name="privacy_policy" class="tox-target">{!! old("privacy_policy", $privacy_policy) !!}</textarea>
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
			selector: '#privacy_policy',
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
