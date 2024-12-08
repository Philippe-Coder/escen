<?php

namespace App\Policies;

use App\Enums\TypeRoleEnum;
use App\Models\{Admin, Program};

class ProgramPolicy
{

	public function viewAny(Admin $admin): bool
	{
		return true;
	}

	public function view(Admin $admin, Program $program): bool
	{
		return true;
	}

	public function create(Admin $admin): bool
	{
		return $admin->role->isAbove(TypeRoleEnum::ADMIN);
	}

	public function update(Admin $admin, Program $program): bool
	{
		return $admin->role->isAbove(TypeRoleEnum::ADMIN) ;
	}

	public function delete(Admin $admin, Program $program): bool
	{
		return $admin->role->isAbove(TypeRoleEnum::ADMIN) && $program->getAttribute('church_id') === $admin->getAttribute('church_id');
	}

	public function restore(Admin $admin, Program $program): bool
	{
		return $admin->role->isAbove(TypeRoleEnum::ADMIN) && $program->getAttribute('church_id') === $admin->getAttribute('church_id');
	}

	public function forceDelete(Admin $admin, Program $program): bool
	{
		return $admin->role->isAbove(TypeRoleEnum::ADMIN) && $program->getAttribute('church_id') === $admin->getAttribute('church_id');
	}
}
