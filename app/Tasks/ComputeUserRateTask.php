<?php

namespace App\Tasks;

use App\Enums\DemandeStatutEnum;
use App\Models\User;

// Contrairement aux autres parties du code, les colonnes prennent le point de vue de l'utilisateur courant.
// La colonne initiator_score_sum sera à colonne de base pour calculer la somme de mes notes reçues en tant qu'initiateur,
// La colonne initiator_score_count sera à colonne de base pour calculer le nombre de notes que j'ai reçues en tant qu'initiateur,
// La colonne appliquant_score_sum sera à colonne de base pour calculer la somme de mes notes reçues en tant que passager.
// La colonne appliquant_score_count sera à colonne de base pour calculer le nombre de notes que j'ai reçues en tant qu'initiateur,

class ComputeUserRateTask
{

	public function __invoke(): void
	{
		$users = User::all();

		foreach ($users as $user) {
			$data = $this->getInitiatorRateData($this->getProposedTripsReservations($user));
			$user->increment("initiator_score_sum", $data["sum_rates"]);
			$user->increment("initiator_score_count", $data["count_rates"]);

			$data = $this->getAppliquantRateData($this->getAskedTripsReservations($user));

			$user->increment('appliquant_score_sum', $data['sum_rates']);
			$user->increment('appliquant_score_count', $data['count_rates']);
		}
	}

	/**
	 * Récupération des données pour constituer le score du point de vue "Conducteur"
	 * @param iterable $reservations
	 * @return array
	 */
	public function getInitiatorRateData(iterable $reservations): array
	{
		return $this->getData($reservations, "appliquant_rate");
	}

	/**
	 * Récupération des données pour constituer le score
	 * @param iterable $reservations
	 * @param string $columnName
	 * @return array
	 */
	private function getData(iterable $reservations, string $columnName): array
	{
		$sum_rates = 0;
		$count_rates = 0;
		foreach ($reservations as $reservation) {
			$count_rates++;
			$sum_rates += $reservation->getAttribute($columnName);
		}

		$result['sum_rates'] = $sum_rates;
		$result['count_rates'] = $count_rates;

		return $result;
	}

	public function getProposedTripsReservations(User $user): iterable
	{
		$query = fn($builder) => $builder
			->orWhereNot('initiator_rate', 0)
			->orWhereNot('appliquant_rate', 0)
			->where('status', DemandeStatutEnum::ACCEPTED);

		return $user->trajets()
			->with("reservations", $query)
//			->whereDate('ended_at', today()->subDay())
			->where('rated', true)
			->get()
			->pluck("reservations")
			->flatten();
	}

	/**
	 * Récupération des données pour constituer le score du point de vue "Passager"
	 * @param iterable $reservations
	 * @return array
	 */
	public function getAppliquantRateData(iterable $reservations): array
	{
		return $this->getData($reservations, "initiator_rate");
	}

	public function getAskedTripsReservations(User $user): iterable
	{
		$query = fn($builder) => $builder
			->orWhereNot('initiator_rate', 0)
			->orWhereNot('appliquant_rate', 0)
			->where('status', DemandeStatutEnum::ACCEPTED);

		return $user->trajetUsers()
			->whereRelation(
				'trajet',
				fn($builder) => $builder
//					->whereDate('ended_at', today()->subDay())
					->where('rated', true)
			)
			->where($query)
			->get();
	}
}
