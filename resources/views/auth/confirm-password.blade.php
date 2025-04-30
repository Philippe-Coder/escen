@extends('auth.base', [
	'title' => __('Confirmation de mot de passe'),
	'secondLinkUrl' => url()->previous(),
	'secondLinkText' => __('Revenir en arreière')
])

@section('content')
	<form action="{{route('password.confirm')}}" method="post">
		@csrf

		<div class="form-group mb-3">
			<input type="password" class="form-control" id="password" name="password"
						 placeholder="{{ __('Entrez votre mot de passe') }}">
			<x-forms.error key="password"/>
		</div>

		<div class="d-grid" style="margin-top: 10px">
			<div class="form-group">
				<button class="btn puprple_btn" type="submit">@lang('Confirmer')</button>
			</div>
		</div>
	</form>
@endsection

@section("title_content")
	<div class="section_title">
		<h2> @lang('Confirmation de mot de passe')</h2>
		<p>{!! getSentence("password-confirm") !!}</p>
		<x-success-alert/>
	</div>
@endsection

