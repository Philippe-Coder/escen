<?php

namespace App\Enums;

use App\Traits\EnumToolsTrait;
use Illuminate\Support\Collection;

enum TypeRoleEnum: string
{

    use EnumToolsTrait;

    case ADMIN = 'Admin';

    case SUPERADMIN = 'Super-admin';

    case PILOTE = 'Pilote';

    case COPILOTES = 'Copilotes';

    case RESPO_DEP = 'Responable-dépatement';


    public function getOrder(): int
    {
        return match ($this) {
            TypeRoleEnum::SUPERADMIN => 1,
            TypeRoleEnum::ADMIN => 2,
            TypeRoleEnum::RESPO_DEP => 3,
            TypeRoleEnum::PILOTE => 4,
            TypeRoleEnum::COPILOTES => 5,
        };
    }

    public function getBellow(): array
    {

        $roles = [];

        static::all()->each(function (self $role) use (&$roles) {
            if ($role->getOrder() <= $this->getOrder()) {
                $roles[] = $role;
            }
        });
        return $roles;
    }
}
