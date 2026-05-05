<?php

namespace App\Http\Controllers\Provider;

use App\Http\Controllers\Controller;
use App\Services\WorkingHoursService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Exception;

class AvailabilityController extends Controller
{
    public function __construct(
        protected WorkingHoursService $workingHoursService
    ) {}

    /**
     * Toggle availability for a single slot.
     */
    public function toggle(int $id): JsonResponse
    {
        try {
            $slot = $this->workingHoursService->toggleSlotAvailability($id, Auth::user()->provider->id);
            
            return response()->json([
                'success' => true,
                'is_available' => $slot->is_available,
                'message' => __('Slot status updated.')
            ]);
        } catch (Exception $e) {
            return response()->json([
                'success' => false,
                'message' => $e->getMessage()
            ], 400);
        }
    }

    /**
     * Bulk toggle availability for multiple slots.
     */
    public function bulkToggle(Request $request): JsonResponse
    {
        $request->validate([
            'slot_ids' => ['required', 'array'],
            'make_available' => ['nullable', 'boolean']
        ]);

        try {
            $result = $this->workingHoursService->bulkToggleSlots(
                $request->slot_ids,
                Auth::user()->provider->id,
                $request->input('make_available')
            );

            return response()->json([
                'success' => true,
                'updated_count' => count($result['updated']),
                'skipped_count' => count($result['skipped']),
                'message' => __(':count slots updated.', ['count' => count($result['updated'])])
            ]);
        } catch (Exception $e) {
            return response()->json([
                'success' => false,
                'message' => $e->getMessage()
            ], 400);
        }
    }
}
