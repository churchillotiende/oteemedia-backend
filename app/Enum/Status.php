<?php

namespace App\Enum;

enum Status: string
{
    case ACTIVE = 'active';
    case COMPLETED = 'completed';
    case INACTIVE = 'inactive';
    case APPROVED = 'approved';
}
