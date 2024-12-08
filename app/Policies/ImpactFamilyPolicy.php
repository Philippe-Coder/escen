<?php

namespace App\Policies;

use App\Enums\TypeRoleEnum;
use App\Models\{Admin, ImpactFamily, Program};

class ImpactFamilyPolicy
{

	public function viewAny(Admin $admin): bool
	{
		return true;
	}

	public function view(Admin $admin, ImpactFamily $impactFamily): bool
	{
		return true;
	}

	public function create(Admin $admin): bool
	{
		return $admin->role->isAbove(TypeRoleEnum::ADMIN);
	}

	public function update(Admin $admin, ImpactFamily $impactFamily): bool
	{
		return $admin->role->isAbove(TypeRoleEnum::ADMIN) && $impactFamily->getAttribute('church_id') === $admin->getAttribute('church_id');
	}

	public function delete(Admin $admin, ImpactFamily $impactFamily): bool
	{
		return $admin->role->isAbove(TypeRoleEnum::ADMIN) && $impactFamily->getAttribute('church_id') === $admin->getAttribute('church_id');
	}
}
