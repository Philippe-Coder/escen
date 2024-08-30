@extends('auth.base', ['title' => __('Mot de passe oublié')])

@section('content')
	<div class="my-card mx-3">
		<div style="text-align: center;">
			<img src="{{ asset('assets/images/logo-icc.png') }}" class="logo-image" alt="Logo">
			{{--			<h2>{{__('Réinitialisation de mot de passe')}}</h2>--}}
			<p>{{__('Réinitialisation de mot de passe')}}</p>
			<x-success-alert/>
		</div>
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
				<button type="submit" class="btn btn-primary col-12">{{ __('Réinitialiser mon mot de passe') }}</button>
			</div>
			<div class="d-flex"
					 style="color: #6610f2; margin-top: .5rem; display: flex !important; justify-content: center !important; align-items: baseline !important; text-align: right !important;">
				<a href="{{ route('login') }}" style=" text-decoration: underline">
					<h6 class="text-primary underline f-w-400 mb-0">{{__('Revenir à la page de connexion')}}</h6>
				</a>
			</div>
		</form>
	</div>
@endsection
