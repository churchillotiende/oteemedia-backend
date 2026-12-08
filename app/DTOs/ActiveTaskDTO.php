<?php

namespace App\DTOs;

use App\Enum\TimerStatus;
use Carbon\Carbon;

class ActiveTaskDTO
{
    public function __construct(
        public ?Carbon $start_time,
        public float $elapsed_time,
        public string $timer_on,
        public TimerStatus $timer_status,
        public ?int $time_entry_id,
    ) {}
}
