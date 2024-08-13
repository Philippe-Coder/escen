<?php

namespace App\Enums;

use App\Traits\EnumValuesTrait;

enum TypeRoleEnum: string
{

    use EnumValuesTrait;
    
    case ADMIN = 'Admin';

    case SUPERADMIN = 'Super-admin';
}
