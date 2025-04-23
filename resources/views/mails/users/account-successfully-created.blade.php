@php use App\Enums\LocaleEnum; @endphp
@extends("mails.base", [
	"title" => "",
	"fullName" => $user->getFullName()
])

@section("content")
	@if($locale === LocaleEnum::FR)
		<p>
			Bienvenue officiellement sur l’application <strong>{{ env("APP_NAME") }}</strong>
		</p>
		<p>
			Votre inscription a été validée et vous pouvez dès maintenant vous connecter et profiter des premières fonctionnalités de l'application.
		</p>
		<p>
			<strong>Église locale :</strong> {{ $user->church->name }}<br>
			@if($user->department)<strong>Département :</strong> {{ $user->department->name }}<br>@endif
			@if($user->impactFamily)<strong>Famille d’impact :</strong> {{ $user->impactFamily->name }}<br>@endif
		</p>
		<p>
			Pour profiter pleinement de l’expérience, nous vous invitons à :
		</p>
		<ul>
			<li>Compléter votre profil</li>
			<li>Activer les notifications</li>
			<li>Suivre les étapes de certification pour être reconnu comme utilisateur fiable</li>
		</ul>

		<p><strong>Certification de votre compte (obligatoire pour utiliser toutes les fonctionnalités) :</strong></p>
		<p>
			Pour garantir la sécurité de tous, chaque compte doit être certifié. Merci de fournir :
		</p>
		<ul>
			<li><strong>Une pièce d’identité</strong> (obligatoire pour tous les utilisateurs)</li>
			<li><strong>Un permis de conduire</strong> (si vous êtes conducteur)</li>
		</ul>

		<p><strong>Vous souhaitez proposer du covoiturage ?</strong></p>
		<p>Merci d’enregistrer votre véhicule en téléversant :</p>
		<ul>
			<li><strong>La carte grise</strong></li>
			<li><strong>Le certificat de visite technique</strong></li>
			<li><strong>L’attestation d’assurance</strong></li>
		</ul>

		<p>
			<strong>Attention :</strong> Un compte non certifié ne pourra pas accéder à toutes les fonctionnalités de l’application et ne sera pas reconnu comme fiable par les autres membres.
		</p>
		<p>
			Rendez-vous dans les paramètres de l’application pour compléter vos informations dès maintenant.
		</p>

		<p>
			Nous sommes heureux de vous compter parmi les membres engagés d’une Église connectée, fraternelle et solidaire.
		</p>
	@else
		<p>
			Welcome officially to the <strong>{{ env("APP_NAME") }}</strong> application!
		</p>
		<p>
			Your registration has been approved, and you can now log in and start using the app’s features.
		</p>
		<p>
			<strong>Local Church:</strong> {{ $user->church->name }}<br>
			@if($user->department)<strong>Département :</strong> {{ $user->department->name }}<br>@endif
			@if($user->impactFamily)<strong>Impact Family :</strong> {{ $user->impactFamily->name }}<br>@endif
		</p>
		<p>
			To get the most out of your experience, we encourage you to:
		</p>
		<ul>
			<li>Complete your profile</li>
			<li>Enable notifications</li>
			<li>Follow the certification steps to be recognized as a trusted user</li>
		</ul>

		<p><strong>Account Certification (required to access all features):</strong></p>
		<p>
			To ensure everyone's safety, each account must be certified. Please provide:
		</p>
		<ul>
			<li><strong>An identity document</strong> (mandatory for all users)</li>
			<li><strong>A driver's license</strong> (if you are a driver)</li>
		</ul>

		<p><strong>Would you like to offer carpool rides?</strong></p>
		<p>Please register your vehicle by uploading the following documents:</p>
		<ul>
			<li><strong>The vehicle registration document</strong></li>
			<li><strong>The technical inspection certificate</strong></li>
			<li><strong>The insurance certificate</strong></li>
		</ul>

		<p>
			<strong>Important:</strong> An uncertified account will not be able to access all the features of the application and will not be recognized as trustworthy by other members.
		</p>
		<p>
			Go to the application settings now to complete your information.
		</p>


		<p>
			We are glad to count you among the committed members of a connected, fraternal, and supportive Church.
		</p>

	@endif
@endsection
