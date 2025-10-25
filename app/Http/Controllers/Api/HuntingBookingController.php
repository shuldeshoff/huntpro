<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Requests\StoreHuntingBookingRequest;
use App\Http\Resources\HuntingBookingResource;
use App\Models\Guide;
use App\Models\HuntingBooking;
use Illuminate\Http\JsonResponse;

class HuntingBookingController extends Controller
{
    /**
     * Store a newly created booking.
     *
     * @param StoreHuntingBookingRequest $request
     * @return HuntingBookingResource|JsonResponse
     */
    public function store(StoreHuntingBookingRequest $request): HuntingBookingResource|JsonResponse
    {
        $validated = $request->validated();

        // Find the guide
        $guide = Guide::find($validated['guide_id']);

        if (!$guide) {
            return response()->json([
                'message' => 'Guide not found.',
                'errors' => [
                    'guide_id' => ['The selected guide does not exist.']
                ]
            ], 404);
        }

        // Check if guide is active
        if (!$guide->is_active) {
            return response()->json([
                'message' => 'The selected guide is not available.',
                'errors' => [
                    'guide_id' => ['This guide is currently inactive.']
                ]
            ], 400);
        }

        // Check if guide is available on the requested date
        if (!$guide->isAvailableOn($validated['date'])) {
            return response()->json([
                'message' => 'Booking conflict detected.',
                'errors' => [
                    'date' => ['The selected guide is already booked for this date.']
                ]
            ], 422);
        }

        // Create the booking
        $booking = HuntingBooking::create($validated);
        $booking->load('guide');

        return (new HuntingBookingResource($booking))
            ->response()
            ->setStatusCode(201);
    }
}

