<?php

namespace App\Http\Controllers;

use App\Http\Actions\Booking\GetAvailableSlotsAction;
use App\Http\Actions\Booking\StoreAction;
use App\Http\Requests\Booking\AvailableSlotsRequest;
use App\Http\Requests\Booking\StoreRequest;
use App\Http\Responses\ApiSuccessResponse;
use App\Models\BookingModel;
use App\Models\ServiceModel;
use Inertia\Inertia;

class BookingController extends Controller
{
    public function __construct(
        private readonly GetAvailableSlotsAction $getAvailableSlotsAction,
        private readonly StoreAction $storeAction,
    ){}
    public function index()
    {
        $services = ServiceModel::with('serviceDuration')->get();
        return Inertia::render('Booking/Index', [
            'services' => $services
        ]);
    }

    public function getAvailableSlots(AvailableSlotsRequest $request)
    {
        $availableSlots = $this->getAvailableSlotsAction->handle($request);
        return new ApiSuccessResponse(['slots' => $availableSlots]);
    }

    public function store(StoreRequest $request)
    {
        $this->storeAction->handle($request);
    }

    public function success(BookingModel $booking)
    {
        return Inertia::render('Booking/Success', [
            'booking' => $booking->load('service')
        ]);
    }
}
