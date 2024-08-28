@extends('auth.base', ['title' => __('Page de connexion')])

@section('content')
	<div class="my-card mx-3">
		<div style="text-align: center;">
			<img src="{{ asset('assets/images/logo-icc.png') }}" class="logo-image" alt="Logo">
			<h2>{{__('Connexion')}}</h2>
			<p>{{__('Veuillez vous connecter pour continuer')}}</p>
			<x-success-alert/>
		</div>
		<form action="{{route('login')}}" method="post">
			@csrf
			<div class="form-group mb-3">
				<input type="email" class="form-control" value="{{ old('email')}}"
							 id="email" name="email" placeholder="{{ __('Adresse Email') }}">
				<x-forms.error key="email"/>
			</div>
			<div class="form-group mb-3">
				<input type="password" class="form-control" id="password" name="password" placeholder="{{ __('Mot de passe') }}">
				<x-forms.error key="password"/>
			</div>
			<div class="d-flex justify-content-between align-items-baseline" style="display: flex !important;
			justify-content: space-between !important; align-items: baseline !important;">
				<div class="form-check">
					<input class="form-check-input input-primary" type="checkbox" id="remember" name="remember" checked="">
					<label class="form-check-label text-muted" for="remember">{{__('Se souvenir de moi')}}</label>
				</div>
				<a href="{{ route('password.request') }}">
					<h6 class="text-secondary f-w-400 mb-0">{{__('Mot de passe oublié?')}}</h6>
				</a>
			</div>
			<div class="d-grid" style="margin-top: 10px">
				<button type="submit" class="btn btn-primary col-12">{{ __('Me connecter') }}</button>
			</div>
		</form>
	</div>
@endsection
