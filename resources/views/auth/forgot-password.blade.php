@extends('auth.base', [
	'title' => __('Mot de passe oublié'),
	'secondLinkUrl' => route("login"),
	'secondLinkText' => __('Me connecter')
])

@section("content")
	<form action="{{ route('password.email') }}" method="post">
		@csrf
		<input type="hidden" name="driver" value="api">
		<div class="form-group mb-3">
			<input type="email" class="form-control" id="email" name="email" placeholder="{{ __('Adresse Email') }}">
			<x-forms.error key="email"/>
		</div>
		<div class="d-grid" style="margin-top: 10px">
			<div class="form-group">
				<button class="btn puprple_btn" type="submit">@lang('Récupérer mon mot de passe')</button>
			</div>
		</div>
	</form>
@endsection

@section("title_content")
	<div class="section_title">
		<h2> @lang('Mot de passe oublié')</h2>
		<p>@lang('Veuillez entrer votre adresse email pour la récupération de votre mot de passe')</p>
		<x-success-alert/>
	</div>
@endsection

