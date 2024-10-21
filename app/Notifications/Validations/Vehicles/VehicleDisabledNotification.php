<?php

namespace App\Notifications\Validations\Vehicles;

use App\Models\Paper;
use App\Models\Vehicle;
use App\Notifications\FcmNotification;

class VehicleDisabledNotification extends FcmNotification
{
	/**
	 * Initialise une notification indiquant qu'un véhicule a été suspendu.
	 *
	 * @param Paper $paper L'objet représentant le document associé à la suspension du véhicule.
	 */
	public function __construct(
		Paper $paper // Le document associé à la suspension du véhicule.
	)
	{
		// Récupère la langue locale de l'utilisateur à partir du document.
		$this->locale = $paper->identifiable->user->locale->value;

		// Appelle le constructeur parent de FcmNotification avec des données localisées.
		parent::__construct(
			__('Suspension de véhicule', locale: $this->locale), // Titre de la notification, localisé.
			__('Expiration de pièce et suspension de véhicule', locale: $this->locale), // Corps de la notification, localisé.
			$this->getContent($paper), // Contenu additionnel généré dynamiquement.
		);
	}

	/**
	 * Génère le contenu dynamique de la notification en fonction des données du document.
	 *
	 * @param Paper $paper L'objet représentant le document associé à la suspension.
	 *
	 * @return string Le contenu dynamique de la notification.
	 */
	private function getContent(Paper $paper): string
	{
		// Récupère une phrase localisée et remplace les placeholders par les données pertinentes.
		return getApiSentence('vehicle-disabled', $paper->identifiable->user->locale)
			->replace(':fullName', $paper->identifiable->user->getFullName()) // Remplace le placeholder du nom complet de l'utilisateur.
			->replace(':paper', __('la') . ' ' . $paper->type->translated($paper->identifiable->user->locale)) // Remplace le placeholder pour le type de document.
			->replace(':vehicle', $this->getVehicleData($paper->identifiable)); // Remplace le placeholder pour les données du véhicule.
	}

	/**
	 * Récupère les données du véhicule sous forme de chaîne formatée.
	 *
	 * @param Vehicle $vehicle L'objet représentant le véhicule.
	 *
	 * @return string Les données du véhicule (marque, modèle et immatriculation).
	 */
	private function getVehicleData(Vehicle $vehicle): string
	{
		// Retourne une chaîne formatée contenant la marque, le modèle et l'immatriculation du véhicule.
		return $vehicle->getAttribute('brand')
			. ' ' . $vehicle->getAttribute('model')
			. ' ' . __('immatriculé') . ' ' . $vehicle->getAttribute('immatriculation'); // Formate et retourne les informations du véhicule.
	}
}
