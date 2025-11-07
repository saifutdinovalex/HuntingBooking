<?php

declare(strict_types=1);

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Requests\CreateHuntingBookingRequest;
use App\Http\Resources\HuntingBookingResource;
use App\Models\Guide;
use App\Models\HuntingBooking;
use Illuminate\Http\JsonResponse;
use Illuminate\Support\Facades\DB;
use Throwable;

class HuntingBookingController extends Controller
{
    public function store(CreateHuntingBookingRequest $request): JsonResponse|HuntingBookingResource
    {
        try {
            DB::beginTransaction();

            $guide = Guide::find($request->guide_id);
            
            if (!$guide?->is_active) {
                DB::rollBack();
                return response()->json([
                    'message' => 'Selected guide is not available'
                ], 422);
            }

            $booking = new HuntingBooking($request->validated());

            if (!$booking->isGuideAvailable()) {
                DB::rollBack();
                return response()->json([
                    'message' => 'Guide is already booked for this date'
                ], 422);
            }

            $booking->save();
            DB::commit();

            return new HuntingBookingResource($booking);

        } catch (Throwable $e) {
            DB::rollBack();
            
            report($e);
            
            return response()->json([
                'message' => 'Failed to create booking'
            ], 500);
        }
    }
}