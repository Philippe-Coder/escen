@php use App\Enums\LocaleEnum;use App\Models\Setting; @endphp
@extends("mails.base", [
	"title" => __("Accès Super Administrateur – Application ICC Togo"),
	"fullName" => $fullName
])

@section("content")
	@if($locale === LocaleEnum::FR)
		<p>
			Nous avons le plaisir de vous informer que vous avez été ajouté(e) en tant qu’<strong>Administrateur</strong> sur
			l’application <strong>Covoiturage ICC Togo</strong> pour le campus <strong>{{$churchName}}</strong>.
		</p>
		<p>
			En tant qu’administrateur, vous avez désormais accès aux fonctionnalités suivantes :
		</p>
		<ul>
			<li>Gestion des utilisateurs (ajout, modification, suppression, affectation de rôles)</li>
			<li>Approbation et suivi des inscriptions</li>
			<li>Création, édition et supervision des départements, familles d’impact et activités</li>
			<li>Gestion des trajets, des ressources et des notifications internes</li>
			<li>Supervision globale du bon fonctionnement de la plateforme</li>
		</ul>
		<p>
			Vous jouez un rôle clé dans l’organisation et la fluidité des services proposés à la communauté ICC via
			l’application. Votre contribution est précieuse.
		</p>
		<p>
			Pour commencer, connectez-vous à l’espace Administrateur via :<br>
			<a href="https://covoiturageicctogo.org/admin">https://covoiturageicctogo.org/admin</a>
		</p>
		<p>
			Besoin d’aide ? Contactez l’équipe support à :
			<a href="mailto:{{ Setting::findByName(Setting::SUPPORT_MAIL)?->value }}">
				{{ Setting::findByName(Setting::SUPPORT_MAIL)?->value ?? "support@covoiturageicctogo.org" }}
			</a>
		</p>
		<p>
			Merci pour votre disponibilité et votre esprit de service. Ensemble, nous bâtissons une Église connectée et
			engagée !
		</p>

	@else
		<p>
<<<<<<< HEAD
			You have been appointed as a <strong>Super Administrator</strong> of the ICC Togo application for the campus
			<strong>{{$churchName}}</strong>.
=======
			We are pleased to inform you that you have been added as an <strong>Administrator</strong> on the <strong>ICC Togo
				Carpooling</strong> application for the <strong>{{$churchName}}</strong> campus.
>>>>>>> 3084c571db88cb49c17fc3c5957bf1268b8f1c04
		</p>
		<p>
			As an administrator, you now have access to the following features:
		</p>
		<ul>
			<li>User management (add, edit, delete, assign roles)</li>
			<li>Approval and tracking of registrations</li>
			<li>Creation, editing, and supervision of departments, Impact Families, and activities</li>
			<li>Management of rides, resources, and internal notifications</li>
			<li>Overall supervision of the platform’s proper functioning</li>
		</ul>
		<p>
			You play a key role in the organization and smooth running of the services offered to the ICC community through
			the application. Your contribution is valuable.
		</p>
		<p>
			To get started, log in to the Administrator space at:<br>
			<a href="https://covoiturageicctogo.org/admin">https://covoiturageicctogo.org/admin</a>
		</p>
		<p>
			Need help? Contact the support team at:
			<a href="mailto:{{ Setting::findByName(Setting::SUPPORT_MAIL)?->value }}">
				{{ Setting::findByName(Setting::SUPPORT_MAIL)?->value ?? "support@covoiturageicctogo.org" }}
			</a>
		</p>
		<p>
			Thank you for your availability and spirit of service. Together, we are building a connected and committed Church!
		</p>

	@endif

@endsection
