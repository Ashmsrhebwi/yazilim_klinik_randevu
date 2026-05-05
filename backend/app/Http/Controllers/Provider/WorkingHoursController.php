<?php

namespace App\Http\Controllers\Provider;

use App\Http\Controllers\Controller;
use App\Http\Requests\StoreWorkingHoursRequest;
use App\Services\WorkingHoursService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\View\View;
use Exception;

class WorkingHoursController extends Controller
{
    public function __construct(
        protected WorkingHoursService $workingHoursService
    ) {}

    /**
     * Display the provider's working hours and schedule.
     */
    public function index(Request $request): View
    {
        $providerId = Auth::user()->provider->id;
        $startDate = $request->query('start_date', now()->format('Y-m-d'));
        $endDate = $request->query('end_date', now()->addDays(14)->format('Y-m-d'));

        $schedule = $this->workingHoursService->getProviderSchedule($providerId, $startDate, $endDate);

        return view('provider.working-hours.index', compact('schedule', 'startDate', 'endDate'));
    }

    /**
     * Show form to add new available time slots.
     */
    public function create(): View
    {
        return view('provider.working-hours.create');
    }

    /**
     * Generate and store new time slots.
     */
    public function store(StoreWorkingHoursRequest $request): RedirectResponse
    {
        try {
            $count = $this->workingHoursService->generateTimeSlots(
                Auth::user()->provider->id,
                $request->start_date,
                $request->end_date,
                $request->days_of_week,
                $request->start_time,
                $request->end_time,
                (int) $request->slot_duration
            );

            return redirect()->route('provider.working-hours.index')
                ->with('success', __(':count new time slots generated successfully!', ['count' => $count]));

        } catch (Exception $e) {
            return back()->withInput()->with('error', $e->getMessage());
        }
    }

    /**
     * Delete an available slot.
     */
    public function destroy(int $id): RedirectResponse
    {
        try {
            $this->workingHoursService->deleteAvailableSlot($id, Auth::user()->provider->id);
            return back()->with('success', __('Time slot deleted successfully.'));
        } catch (Exception $e) {
            return back()->with('error', $e->getMessage());
        }
    }
}
