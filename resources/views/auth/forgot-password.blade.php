@extends('auth.base', ['title' => __('Mot de passe oublié')])

@section('content')
	<div class="my-card mx-3">
		<div style="text-align: center;">
			<img src="{{ asset('assets/images/logo-icc.png') }}" class="logo-image" alt="Logo">
			<h2>{{__('Mot de passe oublié')}}</h2>
			<p>{{__('Veuillez entrer votre adresse email pour la récupération de votre mot de passe')}}</p>
			<x-success-alert/>
		</div>
		<form action="{{ route('password.email') }}" method="post">
			@csrf
			<input type="hidden" name="driver" value="api">
			<div class="form-group mb-3">
				<input type="email" class="form-control" id="email" name="email" placeholder="{{ __('Adresse Email') }}">
				<x-forms.error key="email"/>
			</div>
			<div class="d-grid mb-3" style="margin-top: 10px">
				<button type="submit" class="btn btn-primary col-12">{{ __('Récupérer mon mot de passe') }}</button>
			</div>
			<div class="d-flex" style="display: flex !important; justify-content: space-between !important; align-items: baseline !important; text-align: right !important;">
				<a href="{{ route('login') }}" style="margin-top: .5rem">
					<h6 class="text-primary underline f-w-400 mb-0">{{__('Me connecter')}}</h6>
				</a>
			</div>
		</form>
	</div>
@endsection
