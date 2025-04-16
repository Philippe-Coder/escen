@php use App\Enums\LocaleEnum;use App\Models\Setting; @endphp
@extends("mails.base", [
	"title" => getSentence("impact-family-new-pilot", $locale),
	"fullName" => $fullName
])

@section("content")
	@if($locale === LocaleEnum::FR)

		<p>
			Nous avons le plaisir de vous informer que vous avez été ajouté(e) en tant que
			<strong>Pilote de la Famille</strong> <strong>{{ $impactFamilyName }}</strong>,
			située à <strong>{{ $address }}</strong>, sur l’application
			<strong>Covoiturage ICC Togo</strong>.
		</p>

		<p>À ce titre, vous avez la possibilité de :</p>
		<ul>
			<li>Gérer les membres de votre Famille d’Impact (notamment en approuvant leurs comptes utilisateur) ;</li>
			<li>Programmer des activités et rencontres spécifiques à votre famille ;</li>
			<li>Faciliter l’organisation des trajets pour les cultes et événements ICC ;</li>
			<li>Accompagner vos membres dans l’utilisation de l’application ;</li>
			<li>Favoriser la fraternité et le service dans l’esprit de l’Église.</li>
		</ul>

		<p>
			<strong>🔑 Vos accès sont désormais activés.</strong>
			Vous pouvez vous connecter à votre espace pilote depuis l’application et commencer par approuver les comptes des
			membres de votre famille.
		</p>

		<p>
			Pour toute question ou besoin d’assistance, notre équipe est à votre disposition à l’adresse suivante :
			<a href="mailto:{{ Setting::findByName(Setting::SUPPORT_MAIL)?->value }}">
				{{ Setting::findByName(Setting::SUPPORT_MAIL)?->value ?? "support@covoiturageicctogo.org"}}
			</a>
		</p>

		<p>
			<strong>
				Merci pour votre engagement au service du Corps de Christ. Ensemble, avançons vers l’impact !
			</strong>
		</p>

		<div class="alert alert-info mt-4">
			<strong>Que Dieu vous bénisse richement,</strong><br>
			L’équipe Covoiturage ICC Togo <br>
			<strong>
				<a href="mailto:{{ Setting::findByName(Setting::SUPPORT_MAIL)?->value }}">
					{{ Setting::findByName(Setting::SUPPORT_MAIL)?->value ?? "support@covoiturageicctogo.org"}}
				</a>
			</strong>
		</div>
	@else
		<p>
			We are pleased to inform you that you have been designated as
			<strong>{{ $address }}</strong> of <strong>{{ $churchName }}</strong> on the
			<strong>ICC Togo Carpooling</strong> app.
			<strong>Impact Family Host</strong> <strong>{{ $impactFamilyName }}</strong>,
		</p>

		<p>In this role, you will have the ability to:</p>
		<ul>
			<li>Manage your Impact Family members (including approving their user accounts);</li>
			<li>Schedule activities and meetings specific to your family;</li>
			<li>Facilitate transportation coordination for ICC worship services and events;</li>
			<li>Guide members in using the application effectively;</li>
			<li>Foster fellowship and service in alignment with the Church’s values.</li>
		</ul>

		<p>
			<strong>🔑 Your access credentials are now active.</strong>
			You may log in to your Pilot dashboard via the application and begin by approving your family members’ accounts.
		</p>

		<p>
			For any questions or assistance, our support team is available at:
			<a href="mailto:{{ Setting::findByName(Setting::SUPPORT_MAIL)?->value }}">
				{{ Setting::findByName(Setting::SUPPORT_MAIL)?->value ?? "support@covoiturageicctogo.org"}}
			</a>
		</p>

		<p>
			<strong>
				Thank you for your commitment to serving the Body of Christ. Together, let us move toward greater impact!
			</strong>
		</p>

		<div class="alert alert-info mt-4">
			<strong>Blessings,</strong><br>
			The ICC Togo Carpooling Team <br>
			<strong>
				<a href="mailto:{{ Setting::findByName(Setting::SUPPORT_MAIL)?->value }}">
					{{ Setting::findByName(Setting::SUPPORT_MAIL)?->value ?? "support@covoiturageicctogo.org"}}
				</a>
			</strong>
		</div>
	@endif

@endsection
