<?php

namespace Database\Seeders;

// use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use App\Models\BookingModel;
use App\Models\ServiceDurationModel;
use App\Models\ServiceModel;
use Carbon\Carbon;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        $serviceList = [
            [
                'serviceInfo' =>['name' => 'Поездка на квадроцикле'],
                'duration' => [
                    30 => [
                        '2025-10-16 13:00:00',
                        '2025-10-16 16:00:00',
                        '2025-10-17 10:00:00',
                        '2025-10-17 11:00:00',
                        '2025-10-17 13:00:00',
                        '2025-10-17 18:00:00'
                    ],
                    60 => [
                        '2025-10-16 10:00:00',
                    ],

                ]
            ],
            [
                'serviceInfo' =>['name' => 'Тур на эндуро'],
                'duration' => [
                    60 => [
                        '2025-10-16 10:00:00',
                        '2025-10-16 11:30:00',
                        '2025-10-16 18:30:00'
                    ],
                    120 => [
                        '2025-10-17 14:00:00',
                    ],
                ],
            ],
        ];

        foreach ($serviceList as $service) {
            $createdService = ServiceModel::create($service['serviceInfo']);
            $serviceId = $createdService->id;
            foreach ($service['duration'] as $duration => $times) {
                ServiceDurationModel::create(['service_id' => $serviceId, 'duration' => $duration]);
                foreach ($times as $time) {
                    $this->createBooking($serviceId, $duration, $time);
                }

            }
        }
    }

    private function createBooking(int $serviceId, int $duration, string $startTime)
    {
        $start = Carbon::parse($startTime);
        $end = $start->copy()->addMinutes($duration + 30);

        BookingModel::create([
            'service_id' => $serviceId,
            'customer_name' => 'Тест',
            'customer_phone' => '+79999999999',
            'start_time' => $start,
            'end_time' => $end
        ]);
    }
}
