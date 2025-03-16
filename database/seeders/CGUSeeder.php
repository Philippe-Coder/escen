<?php

namespace Database\Seeders;

use App\Models\Setting;
use Illuminate\Database\Seeder;

class CGUSeeder extends Seeder
{
	public function run(): void
	{
		Setting::query()->create([
			"name" => Setting::CGU,
			"value" => "Conditions Générales d'Utilisation (CGU)

Dernière mise à jour : 16 Mars 2025

1. Présentation de l'application

L'application ICC - COVOITURAGE a pour objectif de mettre en relation les membres des campus ICC du Togo afin d'organiser des trajets gratuits pour les activités de l'église Impact Centre Chrétien (ICC).

2. Accès et inscription
2.1 Public cible

L'application est réservée exclusivement aux membres de l'église ICC.

2.2 Inscription et vérification

L'inscription est requise pour utiliser l'application et implique une validation manuelle des pièces d'identité (Carte Nationale d'Identité ou permis de conduire) par des membres désignés par les responsables des campus.

2.3 Authentification

L'accès à l'application se fait via un numéro de téléphone et un mot de passe. Une adresse e-mail est requise pour la réinitialisation du mot de passe.

3. Utilisation des services
3.1 Règles pour publier et rejoindre un trajet
Les utilisateurs doivent posséder des pièces d'identité à jour et validées.
L'initiateur du trajet peut accepter ou refuser des passagers.
Un passager peut annuler sa demande même si elle est acceptée.
Toute annulation ou modification de trajet générera une notification aux personnes concernées.
3.2 Engagements des utilisateurs
Les utilisateurs doivent faire preuve de courtoisie et de respect.
L'initiateur du trajet évalue ses passagers et vice versa.
4. Modération et interdictions
4.1 Comportements interdits
Utilisation abusive de l'application.
Publication de fausses annonces.
Spam et comportement inapproprié.
4.2 Sanctions

En cas de non-respect des règles, les sanctions suivantes peuvent être appliquées :

Avertissement.
Suspension temporaire du compte.
Suppression définitive du compte.
5. Responsabilité et garanties

L'application ICC - COVOITURAGE est une simple plateforme de mise en relation. Elle ne saurait être tenue responsable en cas d'incident, d'accident ou de litige entre utilisateurs.

6. Confidentialité et protection des données
6.1 Données collectées

Les données suivantes sont collectées et conservées :

Nom et prénom.
Adresse e-mail.
Numéro de téléphone.
Historique des trajets.
Messages échangés.
Pièces d'identité.
6.2 Conservation et protection des données
Les données sont stockées dans l'application mobile et dans la partie administrative.
Les utilisateurs peuvent demander la suppression de leurs données selon les modalités définies dans une section dédiée.
Aucune donnée utilisateur n'est partagée avec des tiers.
7. Chat et confidentialité des messages
Les messages échangés via l'application sont chiffrés lors de leur enregistrement.
Ils ne sont accessibles qu'à travers l'application mobile.
Aucune conversation n'est stockée en dehors de l'application.
8. Modification des CGU

Les présentes CGU peuvent être modifiées en fonction des besoins de l'application et de la législation togolaise. Les utilisateurs seront informés à l'avance de toute modification.

9. Droit applicable et contact
Les présentes CGU sont régies par le droit en vigueur en République Togolaise.
Pour toute question ou assistance, veuillez contacter : icc.covoiturage@contact.org ou visiter covoiturage.icc.org/contact."
		]);
	}
}
