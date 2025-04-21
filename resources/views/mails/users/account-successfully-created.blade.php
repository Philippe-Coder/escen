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
		<p>
			We are glad to count you among the committed members of a connected, fraternal, and supportive Church.
		</p>

	@endif
@endsection
