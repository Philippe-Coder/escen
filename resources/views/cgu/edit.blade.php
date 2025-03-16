@extends('base', [
    'title' => __("Conditions générales d'utilisation"),
    'page_name' => __("Conditions générales d'utilisation"),
    'breadcrumbs' => [__("CGU"), __("Éditer")],
])
@section('content')
	<div class="card">
		<form action="{{ route("cgu.update") }}" method="post">
			@csrf
			<div class="card-header text-end">
				<button type="submit" class="btn btn-primary">@lang("Enregistrer")</button>
			</div>
			<div class="card-body">
				<textarea id="cgu" name="cgu" class="tox-target">{!! old("cgu", $cgu) !!}</textarea>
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
			selector: '#cgu',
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
