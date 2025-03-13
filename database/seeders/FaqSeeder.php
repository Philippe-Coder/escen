<?php

namespace Database\Seeders;

use App\Models\Faq;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class FaqSeeder extends Seeder
{
	/**
	 * Exécute les insertions dans la base de données.
	 */
	public function run(): void
	{
		$faqs = [
			[
				'question' => "Qu'est-ce que ICC-covoiturage ?",
				'answer' => 'ICC-covoiturage est une application de mise en relation entre les membres de l’église Impact Centre Chrétien (ICC) pour faciliter le transport lors des activités de l’église. L’objectif est d’encourager l’entraide et de permettre à chacun de se rendre aux événements plus facilement.',
				'category' => 'Général',
				'order' => 1,
				'is_active' => true,
			],
			[
				'question' => "L'application est-elle payante ?",
				'answer' => "Non, l'application est totalement gratuite. Les trajets proposés sont également gratuits, car ils sont basés sur l'esprit de solidarité entre les membres de l’église.",
				'category' => 'Général',
				'order' => 2,
				'is_active' => true,
			],
			[
				'question' => 'Qui peut utiliser ICC-covoiturage ?',
				'answer' => 'Seuls les membres de l’église ICC peuvent utiliser l’application. Un système de vérification est mis en place pour s’assurer que chaque utilisateur est bien membre d’un campus ICC.',
				'category' => 'Général',
				'order' => 3,
				'is_active' => true,
			],
			[
				'question' => "Comment puis-je m'inscrire sur ICC-covoiturage ?",
				'answer' => 'Pour vous inscrire, vous devez fournir vos informations personnelles, votre campus ICC, ainsi qu’une validation de votre identité via un système de confirmation interne à l’église.',
				'category' => 'Inscription et connexion',
				'order' => 4,
				'is_active' => true,
			],
			[
				'question' => 'J’ai oublié mon mot de passe, comment le récupérer ?',
				'answer' => "Vous pouvez réinitialiser votre mot de passe en cliquant sur 'Mot de passe oublié' sur l'écran de connexion. Un email de réinitialisation vous sera envoyé si votre compte est bien enregistré.",
				'category' => 'Inscription et connexion',
				'order' => 5,
				'is_active' => true,
			],
			[
				'question' => 'Comment proposer un trajet ?',
				'answer' => 'Vous pouvez proposer un trajet en indiquant votre lieu de départ, votre destination (un campus ou un événement ICC), ainsi que le nombre de places disponibles. Les autres membres pourront alors s’inscrire à votre trajet.',
				'category' => 'Fonctionnalités de l’application',
				'order' => 6,
				'is_active' => true,
			],
			[
				'question' => 'Comment rejoindre un trajet ?',
				'answer' => 'Vous pouvez rechercher un trajet en fonction de votre localisation et de votre destination. Une fois un trajet trouvé, vous pouvez demander à rejoindre le covoiturage et attendre la validation du conducteur.',
				'category' => 'Fonctionnalités de l’application',
				'order' => 7,
				'is_active' => true,
			],
			[
				'question' => 'Puis-je discuter avec les autres membres du trajet ?',
				'answer' => 'Oui, l’application dispose d’un système de chat sécurisé qui permet aux participants d’un même trajet de communiquer entre eux. Tous les messages sont chiffrés et ne sont accessibles que dans l’application.',
				'category' => 'Fonctionnalités de l’application',
				'order' => 8,
				'is_active' => true,
			],
			[
				'question' => 'Mes informations personnelles sont-elles protégées ?',
				'answer' => 'Oui, nous accordons une grande importance à la protection des données. Vos informations ne sont visibles que par les membres avec qui vous partagez un trajet, et elles ne sont jamais partagées avec des tiers.',
				'category' => 'Sécurité et confidentialité',
				'order' => 9,
				'is_active' => true,
			],
			[
				'question' => 'Comment signaler un comportement inapproprié ?',
				'answer' => 'Si vous rencontrez un problème avec un autre utilisateur, vous pouvez le signaler via l’application. L’équipe de modération étudiera votre signalement et prendra les mesures nécessaires.',
				'category' => 'Sécurité et confidentialité',
				'order' => 10,
				'is_active' => true,
			],
			[
				'question' => 'L’application ne fonctionne pas correctement, que faire ?',
				'answer' => "Essayez de fermer et de rouvrir l’application, ou de la mettre à jour via votre store d’applications. Si le problème persiste, contactez notre support via l’onglet 'Aide' de l’application.",
				'category' => 'Problèmes techniques',
				'order' => 11,
				'is_active' => true,
			],
			[
				'question' => 'Comment contacter le support technique ?',
				'answer' => "Vous pouvez nous contacter directement via l’application en utilisant la section 'Aide' ou envoyer un email à notre équipe de support.",
				'category' => 'Problèmes techniques',
				'order' => 12,
				'is_active' => true,
			],
		];

		// Insérer les données dans la table FAQ
		collect($faqs)->map(fn(array $faq) => Faq::query()->create($faq));
	}
}
