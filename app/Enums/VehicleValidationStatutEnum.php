<?php

namespace App\Enums;

use App\Traits\EnumToolsTrait;

/**
 * Énumération définissant les différents statuts de validation des véhicules.
 */
enum VehicleValidationStatutEnum: string
{
	use EnumToolsTrait;

	/**
	 * Statut indiquant que la validation du véhicule est en attente.
	 */
	case PENDING = 'En attente';

	/**
	 * Statut indiquant que la validation du véhicule a été acceptée.
	 */
	case ACCEPTED = 'Acceptée';

	/**
	 * Statut indiquant que le véhicule a été temporairement refusé,
	 * en attente de corrections de la part de l'utilisateur.
	 */
	case TEMPORALLY_REFUSED = 'En attente de corrections';

	/**
	 * Statut indiquant que la validation du véhicule a été catégoriquement refusée.
	 */
	case REFUSED = 'Catégoriquement Refusée';

	/**
	 * Statut indiquant que la validation du véhicule a été suspendue.
	 */
	case SUSPENDED = 'Suspendu';
}
