<?php

namespace App\Enum;

enum SupplierType: string
{
    case CONSULTANT = 'Consultant';
    case SUPPLIES = 'Supplies';
    case TAX_AGENCY = 'Tax Agency';
    case UTILITIES = 'Utilities';
}
