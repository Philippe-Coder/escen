@php use App\Enums\LocaleEnum;use App\Models\Setting; @endphp
@extends("mails.base", [
	"title" => getSentence("impact-family-new-pilot", $locale),
	"fullName" => $fullName
])

@section("content")
	@if($locale === LocaleEnum::FR)

		<p>
			Nous sommes heureux de vous annoncer que votre profil a été activé en tant que
			<strong>Responsable du Département</strong> <strong>{{ $depatementName }}</strong> à
			<strong>{{ $churchName }}</strong> sur l’application
			<strong>Covoiturage ICC Togo</strong>.
		</p>

		<p>🎯 Vos responsabilités incluent désormais :</p>
		<ul>
			<li>La création et la planification des activités et programmes.</li>
			<li>L’approbation des demandes d’adhésion des membres à votre département.</li>
			<li>Le suivi de la participation et de l’engagement au sein de votre équipe.</li>
		</ul>

		<p>
			🛠 Pour accéder à votre espace responsable, connectez-vous simplement à l’application ou au
			site https://admin.covoiturageicctogo.org avec vos identifiants.
			Contactez-nous à tout moment à l’adresse suivante :
			<a href="https://admin.covoiturageicctogo.org">https://admin.covoiturageicctogo.org</a>
			avec vos identifiants. Vous y retrouverez un tableau de bord dédié à la gestion de votre département.
		</p>

		<p>
			🙏 Merci pour votre disponibilité et votre leadership dans l’œuvre de Dieu. Votre rôle est précieux pour le bon
			fonctionnement de l’Église et pour l’édification des membres.
		</p>

		<p>
			Pour toute assistance technique ou question, n’hésitez pas à nous écrire à : <a
				href="mailto:{{ Setting::findByName(Setting::SUPPORT_MAIL)?->value }}">
				{{ Setting::findByName(Setting::SUPPORT_MAIL)?->value ?? "support@covoiturageicctogo.org"}}
			</a>
		</p>

		<div class="alert alert-info mt-4">
			<strong>Que Dieu vous fortifie et vous accompagne dans cette mission !</strong><br>
			Fraternellement <br>
			<strong>
				L’équipe ICC Togo – Application & Support Technique
			</strong>
			<strong>
				<a href="mailto:{{ Setting::findByName(Setting::SUPPORT_MAIL)?->value }}">
					{{ Setting::findByName(Setting::SUPPORT_MAIL)?->value ?? "support@covoiturageicctogo.org"}}
				</a>
			</strong>
		</div>

	@else

		<p>
			We are pleased to inform you that your profile has been activated as
			<strong>Head of the</strong> <strong>{{ $depatementName }}</strong> of <strong>{{ $churchName }}</strong> on the
			<strong>ICC Togo Carpooling</strong> app.
		</p>

		<p>🎯 Your responsibilities now include:</p>
		<ul>
			<li>Creating and scheduling activities and programs.</li>
			<li>Approving membership requests for your department.</li>
			<li>Monitoring participation and engagement within your team.</li>
		</ul>

		<p>
			<strong>🛠 Accessing Your Dashboard:</strong> <br>
			To access your dedicated management space, simply log in to the application or visit
			<a href="https://admin.covoiturageicctogo.org">
				https://admin.covoiturageicctogo.org
			</a> using your credentials. You will find a dashboard tailored to your department’s needs.
		</p>

		<p>
			🙏We sincerely appreciate your willingness to serve and your leadership in God’s work. Your role is vital to the
			smooth functioning of the Church and the edification of its members.
		</p>


		<div class="alert alert-info mt-4">
			<strong>For technical assistance or any questions, please contact us at:</strong><br>
			<a href="mailto:{{ Setting::findByName(Setting::SUPPORT_MAIL)?->value }}">
				{{ Setting::findByName(Setting::SUPPORT_MAIL)?->value ?? "support@covoiturageicctogo.org" }}
			</a>
		</div>

		<div class="alert alert-info mt-4">
			<strong>May God strengthen and guide you in this mission!</strong><br>
			In Christian fellowship <br>
			<strong>The ICC Togo Team – Application & Technical Support</strong>
			<strong>
				<a href="mailto:{{ Setting::findByName(Setting::SUPPORT_MAIL)?->value }}">
					{{ Setting::findByName(Setting::SUPPORT_MAIL)?->value ?? "support@covoiturageicctogo.org"}}
				</a>
			</strong>
		</div>
	@endif

@endsection
