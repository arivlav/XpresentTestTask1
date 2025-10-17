<?php

namespace App\Http\Actions\Booking;

use App\Dto\IsAvailableSlotsDto;
use App\Http\Requests\Booking\AvailableSlotsRequest;
use App\Models\BookingModel;
use App\Models\ServiceDurationModel;
use App\Models\ServiceModel;
use Carbon\Carbon;

class GetAvailableSlotsAction
{
    public function handle(AvailableSlotsRequest $request): array
    {
        $serviceId = $request->service_id;
        $durationVal = $request->duration;
        $service = ServiceModel::findOrFail($serviceId);
        $duration = ServiceDurationModel::where('duration', '=', $durationVal)->where('service_id', '=', $serviceId)->firstOrFail();
        $date = Carbon::parse($request->date);

        return !$date->isSunday() ? $this->calculateAvailableSlots($service, $duration, $date) : [];
    }

    private function calculateAvailableSlots(ServiceModel $service, ServiceDurationModel $duration, Carbon $date): array
    {
        $slots = [];
        $startHour = config('workingHours.start');
        $endHour = config('workingHours.end');

        //todo решение не оптимальное, но думать некогда
        for ($hour = $startHour; $hour < $endHour; $hour++) {
            for ($minute = 0; $minute < 60; $minute += 30) {
                $slotStart = $date->copy()->setTime($hour, $minute);
                $slotEnd = $slotStart->copy()->addMinutes($duration->duration + 30);

                // Проверяем, не выходит ли за пределы рабочего дня
                if ($slotEnd->hour >= $endHour) {
                    continue;
                }

                // Проверяем пересечения с существующими бронированиями
                $isAvailable = BookingModel::isAvailableSlot(new IsAvailableSlotsDto($service->id, $slotStart, $slotEnd));
                if ($isAvailable) {
                    $slots[] = $slotStart->format('H:i');
                }
            }
        }

        return $slots;
    }
}
