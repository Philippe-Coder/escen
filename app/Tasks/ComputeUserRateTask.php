<?php

namespace App\Tasks;

use App\Enums\DemandeStatutEnum;
use App\Models\User;

class ComputeUserRateTask
{
	public function __invoke(): void
	{
		$query = fn($builder) => $builder
			->whereDate('trajet_user.created_at', today()->subDay())
			->orWhereNot('initiator_rate', 0)
			->orWhereNot('appliquant_rate', 0)
			->where('status', DemandeStatutEnum::ACCEPTED);

		User::query()->select('id')
			->withSum(['reservations as appliquant_received_rates_sum' => $query], 'appliquant_rate')
			->withSum(['receivedPropositions as initiator_received_rates_sum' => $query], 'initiator_rate')
			->withCount(['reservations' => $query])
			->withCount(['receivedPropositions' => $query])
			->get()
			->each(fn(User $user) => $user->update([
				'initiator_rates_sum' => ($initiator_received_rates_sum = $user->getAttribute('initiator_received_rates_sum')) ? $user->getAttribute('initiator_rates_sum') + $initiator_received_rates_sum : 0,
				'initiator_rates_count' => $user->getAttribute('initiator_rates_count') + $user->getAttribute('received_propositions_count'),
				'appliquant_rates_sum' => ($appliquant_received_rates_sum = $user->getAttribute('appliquant_received_rates_sum')) ? $user->getAttribute('appliquant_received_rates_sum') + $appliquant_received_rates_sum : 0,
				'appliquant_rates_count' => $user->getAttribute('appliquant_rates_count') + $user->getAttribute('reservations_count')
			])
			);
	}
}
