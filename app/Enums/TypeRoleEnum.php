<?php

namespace App\Enums;

use App\Traits\EnumToolsTrait;

enum TypeRoleEnum: string
{

	use EnumToolsTrait;

	case ADMIN = 'Admin';

	case SUPER_ADMIN = 'Super-admin';

	case PILOTE = 'Pilote';

	case COPILOTES = 'Copilotes';

	case RESPO_DEP = 'Responsable de département';


	public function getBellow(): array
	{

		$roles = [];

		self::all()->each(function (self $role) use (&$roles) {
			if ($role->getOrder() <= $this->getOrder()) {
				$roles[] = $role;
			}
		});
		return $roles;
	}

	public function getOrder(): int
	{
		return match ($this) {
			TypeRoleEnum::SUPER_ADMIN => 1,
			TypeRoleEnum::ADMIN => 2,
			TypeRoleEnum::RESPO_DEP => 3,
			TypeRoleEnum::PILOTE => 4,
			TypeRoleEnum::COPILOTES => 5,
		};
	}

	public function isAbove(self $role, bool $orEqual = true): bool
	{
		return $orEqual ? $this->getOrder() <= $role->getOrder() : $this->getOrder() < $role->getOrder();
	}
}
