<?php

namespace App\Http\Controllers\Patient;

use App\Http\Controllers\Controller;
use App\Models\Provider;
use App\Services\AvailableTimeService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class AvailableTimeController extends Controller
{
    public function __construct(
        protected AvailableTimeService $availableTimeService
    ) {}

    /**
     * Display available slots for a provider.
     */
    public function index(int $providerId, Request $request): View|JsonResponse
    {
        $provider = Provider::with('user')->findOrFail($providerId);
        
        $startDate = $request->query('date'); // Specific date selected or start of range
        $groupedSlots = $this->availableTimeService->getAvailableSlotsForProvider($providerId, $startDate, $startDate);

        if ($request->ajax()) {
            $html = view('patient.available-times._slots-list', [
                'groupedSlots' => $groupedSlots,
                'provider' => $provider
            ])->render();

            return response()->json([
                'html' => $html,
                'count' => $groupedSlots->flatten()->count()
            ]);
        }

        return view('patient.available-times.index', [
            'provider' => $provider,
            'groupedSlots' => $groupedSlots,
            'initialDate' => $startDate ?? now()->format('Y-m-d')
        ]);
    }

    /**
     * Get available dates for the calendar.
     */
    public function availableDates(int $providerId): JsonResponse
    {
        $dates = $this->availableTimeService->getAvailableDatesForProvider($providerId);
        
        return response()->json($dates);
    }
}
