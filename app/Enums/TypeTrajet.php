<?php

namespace App\Enums;

use App\Traits\EnumValuesTrait;

enum TypeTrajet: string
{

    use EnumValuesTrait;
    
    case ONEWAY = 'Aller';
    case RETURN = 'Retour';
    case ROUNDTRIP = 'Aller-Retour';


    
}
