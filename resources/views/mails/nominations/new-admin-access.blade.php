@php use App\Enums\LocaleEnum;use App\Models\Setting; @endphp
@extends("mails.base", [
	"title" => __("Accès Super Administrateur – Application ICC Togo"),
	"fullName" => $fullName
])

@section("content")
	@if($locale === LocaleEnum::FR)

		<h4>Félicitations !</h4>
		<p>
			Vous avez été désigné(e) en tant que <strong>Super Administrateur</strong> de l’application ICC Togo pour le
			campus <strong>{{$churchNam}}</strong>.
		</p>
		<p>
			Ce rôle vous donne des droits étendus sur toute la plateforme, notamment la possibilité de :
		</p>
		<ul>
			<li>Gérer l’ensemble des utilisateurs (ajouts, modifications, suppressions)</li>
			<li>Attribuer des rôles (Pilote, Responsable, etc.)</li>
			<li>Créer, modifier ou supprimer des départements, familles, programmes et activités</li>
			<li>Superviser les inscriptions, publications et trajets sur l’ensemble de l’application</li>
			<li>Accéder aux paramètres techniques et à la configuration générale</li>
		</ul>
		<p>
			Vos accès sont désormais activés. Merci de vous connecter dès que possible pour vérifier et personnaliser votre
			tableau de bord :<br>
			<a href="https://covoiturageicctogo.org">https://covoiturageicctogo.org</a>
		</p>
		<p>
			En tant que Super Admin, vous êtes appelé(e) à veiller à la bonne gestion de la plateforme dans le respect de
			l’esprit et des valeurs de l’Église ICC.
		</p>
		<p>
			Pour toute demande d’assistance technique, contactez-nous à :
			<a href="mailto:{{ Setting::findByName(Setting::SUPPORT_MAIL)?->value }}">
				{{ Setting::findByName(Setting::SUPPORT_MAIL)?->value ?? "support@covoiturageicctogo.org"}}
			</a>
		</p>
		<p>
			Merci pour votre précieuse implication. Que Dieu vous guide dans cette mission de responsabilité et d’impact.
		</p>

	@else
		<h4>Congratulations!</h4>
		<p>
			You have been appointed as a <strong>Super Administrator</strong> of the ICC Togo application for the campus
			<strong>{{$churchName}}</strong>.
		</p>
		<p>
			This role grants you extended rights across the entire platform, including the ability to:
		</p>
		<ul>
			<li>Manage all users (add, edit, delete)</li>
			<li>Assign roles (Driver, Leader, etc.)</li>
			<li>Create, edit, or delete departments, families, programs, and events</li>
			<li>Oversee registrations, posts, and rides throughout the application</li>
			<li>Access technical settings and general configuration</li>
		</ul>
		<p>
			Your access is now activated. Please log in as soon as possible to review and personalize your dashboard:<br>
			<a href="https://covoiturageicctogo.org">https://covoiturageicctogo.org</a>
		</p>
		<p>
			As a Super Admin, you are expected to ensure proper management of the platform in alignment with the spirit and
			values of ICC Church.
		</p>
		<p>
			For any technical support request, contact us at:
			<a href="mailto:{{ Setting::findByName(Setting::SUPPORT_MAIL)?->value }}">
				{{ Setting::findByName(Setting::SUPPORT_MAIL)?->value ?? "support@covoiturageicctogo.org"}}
			</a>
		</p>
		<p>
			Thank you for your valuable involvement. May God guide you in this mission of responsibility and impact.
		</p>

	@endif

@endsection
