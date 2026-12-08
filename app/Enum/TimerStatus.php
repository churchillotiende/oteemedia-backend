<?php

namespace App\Enum;

enum TimerStatus: string
{
    case PENDING = 'pending';
    case ACTIVE = 'active';
    case PAUSED = 'paused';
    case STOPPED = 'stopped';
}
