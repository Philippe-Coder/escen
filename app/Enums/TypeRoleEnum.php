<?php

namespace App\Enums;

use App\Traits\EnumToolsTrait;

enum TypeRoleEnum: string
{

    use EnumToolsTrait;
    
    case ADMIN = 'Admin';

    case SUPERADMIN = 'Super-admin';
}
