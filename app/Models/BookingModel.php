<?php

namespace App\Models;

use App\Dto\IsAvailableSlotsDto;
use App\Dto\IsExistSlotsDto;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class BookingModel extends Model
{
    protected $table = 'bookings';
    protected $fillable = [
        'service_id', 'customer_name', 'customer_phone', 'start_time', 'end_time'
    ];

    protected $casts = [
        'start_time' => 'datetime',
        'end_time' => 'datetime',
    ];

    public function service(): BelongsTo
    {
        return $this->belongsTo(ServiceModel::class);
    }

    public static function isAvailableSlot(IsAvailableSlotsDto $slotsDto): bool
    {
        return !self::where('service_id', $slotsDto->serviceId)
            ->where(function ($query) use ($slotsDto) {
                $slotStart = $slotsDto->slotStart;
                $slotEnd = $slotsDto->slotEnd;
                $query->whereBetween('start_time', [$slotStart, $slotEnd])
                    ->orWhereBetween('end_time', [$slotStart, $slotEnd])
                    ->orWhere(function ($q) use ($slotStart, $slotEnd) {
                        $q->where('start_time', '<', $slotStart)
                            ->where('end_time', '>', $slotEnd);
                    });
            })
            ->exists();
    }

    public static function isExistSlot(IsExistSlotsDto $slotsDto): bool
    {
        $serviceId = $slotsDto->serviceId;
        $startTime = $slotsDto->slotStart;
        $endTime = $slotsDto->slotEnd;
        return (bool) self::where('service_id', $serviceId)
            ->where(function ($query) use ($startTime, $endTime) {
                $query->whereBetween('start_time', [$startTime, $endTime])
                    ->orWhereBetween('end_time', [$startTime, $endTime])
                    ->orWhere(function ($q) use ($startTime, $endTime) {
                        $q->where('start_time', '<', $startTime)
                            ->where('end_time', '>', $endTime);
                    });
            })
            ->first();
    }

}
