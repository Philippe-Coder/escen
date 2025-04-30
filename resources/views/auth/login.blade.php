@extends('auth.base', [
	'title' => __('Page de connexion'),
	'secondLinkUrl' => route("password.request"),
	'secondLinkText' => __('Mot de passe oublié?')
])

@section("content")
	<form action="{{route('login')}}" method="post">
		@csrf
		<div class="form-group mb-3">
			<input type="email" class="form-control" value="{{ old('email')}}"
						 id="email" name="email" placeholder="{{ __('Adresse Email') }}">
			<x-forms.error key="email"/>
		</div>
		<div class="form-group mb-3">
			<input type="password" class="form-control" id="password" name="password"
						 placeholder="{{ __('Mot de passe') }}">
			<x-forms.error key="password"/>
		</div>
		<div class="d-flex justify-content-between align-items-baseline" style="display: flex !important;
			justify-content: space-between !important; align-items: baseline !important;">
			<div class="form-check">
				<input class="form-check-input input-primary" type="checkbox" id="remember" name="remember" checked="">
				<label class="form-check-label text-muted" for="remember">{{__('Se souvenir de moi')}}</label>
			</div>
		</div>
		<div class="d-grid" style="margin-top: 10px">
			<div class="form-group">
				<button class="btn puprple_btn" type="submit">@lang("Me connecter")</button>
			</div>
		</div>
	</form>
@endsection

@section("title_content")
	<div class="section_title">
		<h2> @lang("Bienvenue sur") <span>{{ config("app.name") }}</span></h2>
		<p>@lang("Veuillez vous connecter pour continuer")</p>
	</div>
@endsection
