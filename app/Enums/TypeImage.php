<?php
namespace App\Enums;

use App\Traits\EnumValuesTrait;

enum TypeImage:string{

    use EnumValuesTrait;
    
    case IMAGE = 'default';
    case PERMIS = 'permis';
    case CARTE_GRISE = 'carte-grise';
}
