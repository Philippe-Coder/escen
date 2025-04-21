@php use App\Enums\LocaleEnum; @endphp
@extends("mails.base", [
	"title" => "",
	"fullName" => $userName,
	"locale" => $locale
])

@section("content")
	@if($locale === LocaleEnum::FR)
		<p>
			Votre compte a été vérifié avec succès.
		</p>
		<p>
			Vous êtes désormais reconnu comme <strong>utilisateur certifié</strong> sur l’application <strong>{{env("APP_NAME")}}</strong>.
		</p>
		<p>Vous pouvez maintenant :</p>
		<ul>
			<li>Proposer des trajets en toute sécurité</li>
			<li>Être visible et fiable aux yeux des autres membres</li>
			<li>Accéder à toutes les fonctionnalités de l’application</li>
		</ul>
		<p>
			Merci de faire partie de cette belle famille en mouvement !
		</p>
		<p>
			Que Dieu vous accompagne dans chaque trajet.
		</p>

	@else
		<p>
			Your account has been successfully verified.
		</p>
		<p>
			You are now recognized as a <strong>certified user</strong> on the <strong>{{env("APP_NAME")}}</strong> application.
		</p>
		<p>You can now:</p>
		<ul>
			<li>Offer rides safely</li>
			<li>Be visible and trusted by other members</li>
			<li>Access all the features of the application</li>
		</ul>
		<p>
			Thank you for being part of this beautiful family on the move!
		</p>
		<p>
			May God be with you on every journey.
		</p>
	@endif
@endsection
