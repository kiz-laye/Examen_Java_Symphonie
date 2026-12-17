<?php

namespace App\Enum;

enum StatutMateriel: string
{
    case DISPONIBLE = 'disponible';
    case INDISPONIBLE = 'indisponible';
    case EN_MAINTENANCE = 'en_maintenance';
}