@extends('base', [
    'title' => __("Paramètres"),
    'page_name' => __("Paramètres"),
    'breadcrumbs' => [__("Paramètres")],
])
@section('content')
	<div class="card">
		<div class="card-body row">
			@foreach($settings as $setting)
				<div class="col-md-6 mb-3">
					<x-forms.label :content="__($setting->name)" :for="$setting->id"/>
					<div class="input-group">
						<input type="text" name="{{ $setting->name }}" id="{{ $setting->id }}" class="form-control" placeholder=""
									 value="{{ $setting->value }}">
						<button class="btn btn-primary" onclick="update('{{ $setting->id }}')"
										type="button">@lang("Enregistrer")</button>
					</div>
					{{--					@if($errors->has($setting->code))--}}
					{{--						<div class="error-message">{{ $errors->first($setting->code) }}</div>--}}
					{{--					@endif--}}
				</div>
			@endforeach
		</div>

		<form method="post" id="update-form" hidden="">
			@csrf
			<input type="hidden" id="setting_value" name="value">
		</form>
	</div>
@endsection

@section('script')
	<script>
		let url = '{{ route("settings.update", "slot") }}'

		function update(settingId) {
			document.getElementById("setting_value").value = document.getElementById(settingId).value
			document.getElementById("update-form").action = url.replace("slot", settingId);
			document.getElementById("update-form").submit();
		}
	</script>
@endsection
