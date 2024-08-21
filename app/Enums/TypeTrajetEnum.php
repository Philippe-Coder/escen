<?php

namespace App\Enums;

use App\Traits\EnumToolsTrait;

enum TypeTrajetEnum: string
{

    use EnumToolsTrait;
    
    case ONEWAY = 'Aller';
    case RETURN = 'Retour';
    case ROUNDTRIP = 'Aller-Retour';


    
}
