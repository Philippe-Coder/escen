<?php

namespace App\Policies;

use App\Enums\TypeRoleEnum;
use App\Models\Admin;

class AdminPolicy
{

	public function viewAny(Admin $admin): bool
	{
		return true;
	}

	public function view(Admin $authenticatedAdmin, Admin $admin): bool
	{
		return true;
	}

	public function create(Admin $admin): bool
	{
		return $admin->role->isAbove(TypeRoleEnum::SUPER_ADMIN);
	}

	public function edit(Admin $authenticatedAdmin, Admin $admin): bool
	{
		return $authenticatedAdmin->role->isAbove(TypeRoleEnum::ADMIN);
	}

	public function update(Admin $authenticatedAdmin, Admin $admin): bool
	{
		return $authenticatedAdmin->role->isAbove(TypeRoleEnum::ADMIN);
	}

	public function delete(Admin $authenticatedAdmin, Admin $admin): bool
	{
		return $authenticatedAdmin->role->isAbove(TypeRoleEnum::SUPER_ADMIN);
	}
}
