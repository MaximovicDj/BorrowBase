<?php

namespace App\Enum;

enum EquipmentUnitStatus: string
{
    case Available = 'available';
    case Maintenance  = 'maintenance';
    case Retired = 'retired';
}
