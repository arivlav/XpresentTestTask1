<?php

namespace App\Http\Actions\Booking;

use App\Dto\IsExistSlotsDto;
use App\Http\Requests\Booking\StoreRequest;
use App\Models\BookingModel;
use App\Models\ServiceModel;
use Carbon\Carbon;
use Illuminate\Http\RedirectResponse;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Redirect;
use Illuminate\Http\Response;

class StoreAction
{
    public function handle(StoreRequest $request): RedirectResponse|Response
    {
        $serviceId = $request->service_id;
        $service = ServiceModel::findOrFail($serviceId);
        $startTime = Carbon::parse($request->start_time);

        // Проверка времени (10:00-20:00 по МСК)
        if (!$this->isValidMoscowTime($startTime)) {
            return redirect()->back()->withErrors(['time' => 'Бронирование возможно только с 10:00 до 20:00 по МСК']);
        }

        // Проверка воскресенья
        if ($startTime->isSunday()) {
            return redirect()->back()->withErrors(['time' => 'Бронирование в воскресенье невозможно']);
        }

        // Рассчитываем время окончания
        $endTime = $startTime->copy()->addMinutes($service->duration + 30);

        // оборачиваем все в транзакцию, для исключения возможности записи на пересекающиеся временные слоты
        return DB::transaction(function () use ($serviceId, $startTime, $endTime, $request) {
            if (BookingModel::isExistSlot(new IsExistSlotsDto($serviceId, $startTime, $endTime))) {
                return redirect()->back()->withErrors(['time' => 'Выбранное время уже занято']);
            }

            // Создаем бронирование
            $booking = BookingModel::create([
                'service_id' => $serviceId,
                'customer_name' => $request->customer_name,
                'customer_phone' => $request->customer_phone,
                'start_time' => $startTime,
                'end_time' => $endTime
            ]);

            return Redirect::route('booking.success', ['booking' => $booking]);
        });
    }

    private function isValidMoscowTime(Carbon $time): bool
    {
        $moscowTime = $time->copy()->setTimezone('Europe/Moscow');
        return $moscowTime->hour >= 10 && $moscowTime->hour < 20;
    }
}
