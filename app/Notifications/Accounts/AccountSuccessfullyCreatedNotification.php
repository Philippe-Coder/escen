<?php

namespace App\Notifications\Accounts;

use App\Models\User;
use App\Notifications\FcmNotification;

class AccountSuccessfullyCreatedNotification extends FcmNotification
{

	public function __construct(private readonly User $user)
	{
		parent::__construct(
			__("Création de compte", locale: $this->user->locale->value),
			__("Compte créé avec succès", locale: $this->user->locale->value),
			$this->getContent()
		);
	}

	private function getContent(): string
	{
		$impactFamilySection = $departmentSection = "";
		if ($this->user->department) {
			if ($this->user->impactFamily) {
				$departmentSection = ', ' . __(
					'au département',
					['data' => "<strong>{$this->user->department->name}</strong>"],
					$this->user->locale->value
				);
			} else {
				$departmentSection = __(
					'et au département',
					['data' => "<strong>{$this->user->department->name}</strong>"],
					$this->user->locale->value
				);
			}
		}

		if ($this->user->impactFamily) {
			$impactFamilySection = __(
			"et à la famille d'impact",
			['data' => "<strong>{$this->user->impactFamily->name}</strong>"],
			$this->user->locale->value
			);
		}

		return transformStringBasedOnTokens(
			getApiSentence("account-created-successfully", $this->user->locale), [
				'church' => $this->user->church->name,
				'department_section' => $departmentSection,
				'impact_family_section' => $impactFamilySection
			]
		);
	}
}
