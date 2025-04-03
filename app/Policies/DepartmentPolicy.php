<?php

namespace App\Policies;

use App\Enums\TypeRoleEnum;
use App\Models\Admin;
use App\Models\Department;

class DepartmentPolicy
{

	public function viewAny(Admin $admin): bool
	{
		return true;
	}

	public function view(Admin $admin, Department $department): bool
	{
		return true;
	}

	public function create(Admin $admin): bool
	{
		return $admin->role->isAbove(TypeRoleEnum::ADMIN);
	}

	public function update(Admin $admin, Department $department): bool
	{
//		return true;
		return $admin->role->isAbove(TypeRoleEnum::ADMIN);
	}

	public function delete(Admin $admin, Department $department): bool
	{
		return $admin->role->isAbove(TypeRoleEnum::ADMIN) && ($department->getAttribute('church_id') === $admin->getAttribute('church_id'));
	}
}
