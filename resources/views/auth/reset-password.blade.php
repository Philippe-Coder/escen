@extends('auth.base', [
	'title' => __('Mot de passe oublié'),
	'secondLinkUrl' => route("login"),
	'secondLinkText' => __('Revenir à la page de connexion')
])

@section('content')
	<form action="{{route('password.store')}}" method="post">
		@csrf
		<input type="hidden" name="token" value="{{ $request->route('token') }}">
		<input type="hidden" name="source" value="{{ $request->input('source') }}">

		<div class="form-group mb-3">
			<input type="email" class="form-control" id="email" name="email"
						 value="{{ old('email',$request->input('email')) }}" placeholder="{{ __('Adresse Email') }}">
			<x-forms.error key="email"/>
		</div>
		<div class="form-group mb-3">
			<input type="password" class="form-control" id="password" name="password"
						 placeholder="{{ __('Nouveau mot de passe') }}">
			<x-forms.error key="password"/>
		</div>

		<div class="form-group mb-3">
			<input type="password" class="form-control" id="password_confirmation" name="password_confirmation"
						 placeholder="{{ __('Confirmation du nouveau mot de passe') }}">
			<x-forms.error key="password_confirmation"/>
		</div>

		<div class="d-grid" style="margin-top: 10px">
			<div class="form-group">
				<button class="btn puprple_btn" type="submit">@lang('Réinitialiser mon mot de passe')</button>
			</div>
		</div>
	</form>
@endsection

@section("title_content")
	<div class="section_title">
		<h2> @lang('Mot de passe oublié')</h2>
		<p>@lang('Réinitialisation de mot de passe')</p>
		<x-success-alert/>
	</div>
@endsection
