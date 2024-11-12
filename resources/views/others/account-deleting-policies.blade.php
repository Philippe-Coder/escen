@php use App\Enums\LocaleEnum; @endphp
@extends('auth.base', [
	'title' => __("Politique de suppression de compte")
])

@section('content')
	<div class="my-card-lg mx-3" style="margin-bottom: 0.5rem;">
		<div style="text-align: center;">
			<img src="{{ asset('assets/images/logo-icc.png') }}" class="logo-image" alt="Logo">
			<h2>{{__('Politique de gestion des demandes de suppression de compte')}}</h2>
			{{--			<p>{{__('Veuillez vous connecter pour continuer')}}</p>--}}
		</div>
		<section
			class="text-justify">{{ getSentence('paragraph-1',  $locale = LocaleEnum::tryFromAppLocale(app()->getLocale()))  }}</section>
		<p class="section-title">@lang('Comment demander la suppression de votre compte ?')</p>
		<section>
			<ol class="text-justify">
				<li>@lang('Connectez-vous à votre compte ICC-Covoiturage.')</li>
				<li>@lang('Accédez à la section des Paramètres du compte.')</li>
				<li>@lang('Cliquez sur "Supprimer mon compte" et suivez les instructions affichées.')</li>
				<li>@lang("Vous recevrez un email de confirmation. Si vous souhaitez annuler la suppression avant la fin du délai de
					30")
				</li>
				<li>@lang("jours, vous pouvez cliquer sur le lien fourni dans cet email.")</li>
			</ol>
		</section>
		<p class="section-title">@lang("Types de données supprimées après 30 jours :")</p>
		<section>
			{{ getSentence('paragraph-2', $locale) }}
			<ul>
				<li>
					<b>@lang('Informations personnelles :')</b>
					<ul>
						<li>@lang("Nom de famille")</li>
						<li>@lang("Prénom")</li>
						<li>@lang("Email")</li>
						<li>@lang("Numéro de téléphone")</li>
						<li>@lang("Mot de passe")</li>
						<li>@lang("Photo de profil")</li>
						<li>@lang("Pièces d'identité (carte d'identité, permis de conduire)")</li>
					</ul>
				</li>
				<li>
					<b>@lang("Données relatives aux véhicules enregistrés (si applicable) :")</b>
					<ul>
						<li>@lang("Marque du véhicule")</li>
						<li>@lang("Modèle du véhicule")</li>
						<li>@lang("Immatriculation du véhicule")</li>
						<li>@lang("Images des véhicules")</li>
						<li>@lang("Fichiers des pièces liées à chaque véhicule, y compris :")</li>
						<ul>
							<li>Taxe sur Véhicule Motorisé</li>
							<li>Carte grise</li>
							<li>Assurance</li>
							<li>Visite technique</li>
						</ul>
					</ul>
				</li>
			</ul>
		</section>

		<section>
			{{ getSentence('paragraph-3', $locale) }} <a
				href="mailto:icc.covoiturage@suppert.com">icc.covoiturage@support.com</a>.
		</section>

		<section>
			{{ getSentence('paragraph-4', $locale) }}
		</section>
		<hr>
		<p style="font-size: 8px; text-align: center">
			@lang("Développé par") <a href="https://neostart.tech/" target="_blank">
				<b>Neo Start Technology</b>
			</a>
		</p>
	</div>
@endsection
