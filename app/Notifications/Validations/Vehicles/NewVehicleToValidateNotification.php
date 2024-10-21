<?php

namespace App\Notifications\Validations\Vehicles;

use App\Enums\{GenderEnum, LocaleEnum};
use Illuminate\Bus\Queueable;
use Illuminate\Notifications\Notification;

class NewVehicleToValidateNotification extends Notification
{
	use Queueable;

	// Permet à la notification d'être mise en file d'attente.

	/**
	 * Initialise une notification pour un nouveau véhicule à valider pour les administrateurs du ste.
	 *
	 * @param string $fullName Le nom complet de l'utilisateur concerné par la validation.
	 * @param string $slug Le slug (identifiant) du véhicule à valider.
	 * @param LocaleEnum $localeEnum L'énumération représentant la langue locale à utiliser.
	 */
	public function __construct(
		private readonly string     $fullName,    // Le nom complet de l'utilisateur.
		private readonly string     $slug,        // Le slug du véhicule.
		private readonly LocaleEnum $localeEnum,  // L'énumération de la langue locale.
	)
	{
	}

	/**
	 * Indique les canaux par lesquels la notification sera envoyée.
	 *
	 * @param object $notifiable L'entité qui recevra la notification.
	 *
	 * @return array Un tableau des canaux à utiliser pour envoyer la notification.
	 */
	public function via(object $notifiable): array
	{
		return ['database']; // Envoie uniquement via la base de données.
	}

	/**
	 * Prépare les données de la notification pour le stockage en base de données.
	 *
	 * @param object $notifiable L'entité qui reçoit la notification.
	 *
	 * @return array Les données de la notification à stocker.
	 */
	public function toDatabase(object $notifiable): array
	{
		return [
			'title' => __('Nouveaux papiers de véhicule à valider'), // Titre de la notification, localisé.
			'content' => $this->generateContent(), // Contenu dynamique de la notification.
			'url' => route('vehicles.show-verification', $this->slug) // URL vers la page de vérification du véhicule.
		];
	}

	/**
	 * Génère le contenu dynamique de la notification.
	 *
	 * @return string Le contenu de la notification, avec le nom complet de l'utilisateur inséré.
	 */
	private function generateContent(): string
	{
		// Récupère une phrase localisée et remplace le placeholder par le nom complet de l'utilisateur.
		return getSentence('new-vehicle-to-validate', LocaleEnum::tryFromAppLocale(app()->getLocale()))
			->replace(':fullName', $this->fullName); // Remplace le placeholder du nom complet.
	}
}
