<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\AvailableTime;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Carbon\Carbon;

class AvailableSlotApiController extends Controller
{
    /**
     * List all available slots.
     */
    public function index(Request $request): JsonResponse
    {
        $query = AvailableTime::with('provider.user')
            ->where('is_available', true)
            ->where('date', '>=', Carbon::today());

        if ($request->has('provider_id')) {
            $query->where('provider_id', $request->provider_id);
        }

        if ($request->has('date')) {
            $query->whereDate('date', $request->date);
        }

        $slots = $query->orderBy('date')->orderBy('start_time')->get();

        return response()->json([
            'success' => true,
            'data' => $slots->map(function ($slot) {
                return [
                    'id' => $slot->id,
                    'provider' => [
                        'id' => $slot->provider->id,
                        'name' => $slot->provider->user->name,
                        'specialization' => $slot->provider->specialization,
                    ],
                    'date' => $slot->date->format('Y-m-d'),
                    'start_time' => Carbon::parse($slot->start_time)->format('H:i'),
                    'end_time' => Carbon::parse($slot->end_time)->format('H:i'),
                ];
            })
        ]);
    }
}
