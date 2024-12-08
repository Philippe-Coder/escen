<?php

namespace App\Policies;

use App\Enums\TypeRoleEnum;
use App\Models\{Admin, Title};

class TitlePolicy
{

	public function viewAny(Admin $admin): bool
	{
		return $admin->role->isAbove(TypeRoleEnum::SUPER_ADMIN);
	}

	public function view(Admin $admin, Title $title): bool
	{
		return $admin->role->isAbove(TypeRoleEnum::SUPER_ADMIN);
	}

	public function create(Admin $admin): bool
	{
		return $admin->role->isAbove(TypeRoleEnum::SUPER_ADMIN);
	}

	public function update(Admin $admin, Title $title): bool
	{
		return $admin->role->isAbove(TypeRoleEnum::SUPER_ADMIN);
	}

	public function delete(Admin $admin, Title $title): bool
	{
		return $admin->role->isAbove(TypeRoleEnum::SUPER_ADMIN);
	}

	public function restore(Admin $admin, Title $title): bool
	{
		return $admin->role->isAbove(TypeRoleEnum::SUPER_ADMIN);
	}

	public function forceDelete(Admin $admin, Title $title): bool
	{
		return $admin->role->isAbove(TypeRoleEnum::SUPER_ADMIN);
	}
}
