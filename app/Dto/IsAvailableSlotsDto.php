<?php

namespace App\Dto;

use Carbon\Carbon;

class IsAvailableSlotsDto
{
    public function __construct(
        public int $serviceId,
        public Carbon $slotStart,
        public Carbon $slotEnd
    ){}
}
