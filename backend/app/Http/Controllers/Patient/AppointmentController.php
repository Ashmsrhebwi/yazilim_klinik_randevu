<?php

namespace App\Http\Controllers\Patient;

use App\Http\Controllers\Controller;
use App\Http\Requests\StoreAppointmentRequest;
use App\Models\Appointment;
use App\Models\AvailableTime;
use App\Services\AppointmentService;
use App\Services\AvailableTimeService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\View\View;
use Exception;
use Carbon\Carbon;

class AppointmentController extends Controller
{
    public function __construct(
        protected AppointmentService $appointmentService,
        protected AvailableTimeService $availableTimeService,
        protected \App\Services\AppointmentStatusService $statusService
    ) {}

    /**
     * List all user's appointments in sections.
     */
    public function index(): View
    {
        $userId = Auth::id();
        $today = Carbon::today()->format('Y-m-d');

        $upcoming = Auth::user()->appointments()
            ->with(['provider.user', 'availableTime'])
            ->where('status', 'confirmed')
            ->whereHas('availableTime', function ($q) use ($today) {
                $q->where('date', '>=', $today);
            })
            ->orderBy('created_at', 'desc')
            ->paginate(10, ['*'], 'upcoming');

        $past = Auth::user()->appointments()
            ->with(['provider.user', 'availableTime'])
            ->where(function ($q) use ($today) {
                $q->where('status', 'confirmed')
                  ->whereHas('availableTime', function ($sq) use ($today) {
                      $sq->where('date', '<', $today);
                  });
            })
            ->orderBy('created_at', 'desc')
            ->paginate(10, ['*'], 'past');

        $cancelled = Auth::user()->appointments()
            ->with(['provider.user', 'availableTime'])
            ->where('status', 'cancelled')
            ->orderBy('created_at', 'desc')
            ->paginate(10, ['*'], 'cancelled');

        $upcomingAppointments = $upcoming;
        $pastAppointments = $past;
        $cancelledAppointments = $cancelled;

        return view('patient.appointments.index', compact('upcomingAppointments', 'pastAppointments', 'cancelledAppointments'));
    }

    /**
     * Display detailed appointment information.
     */
    public function show(int $id): View
    {
        $appointment = Auth::user()->appointments()
            ->with(['provider.user', 'availableTime'])
            ->findOrFail($id);

        return view('patient.appointments.show', compact('appointment'));
    }

    /**
     * Show booking confirmation page (New Booking).
     */
    public function create(int $availableTimeId): View
    {
        $slot = AvailableTime::with(['provider.user'])->findOrFail($availableTimeId);

        if (!$slot->is_available) {
            return redirect()->route('patient.providers.index')
                ->with('error', __('This time slot is no longer available.'));
        }

        return view('patient.appointments.create', compact('slot'));
    }

    /**
     * Store a newly created appointment.
     */
    public function store(StoreAppointmentRequest $request): RedirectResponse
    {
        try {
            $appointment = $this->appointmentService->createAppointment(
                Auth::id(),
                $request->available_time_id,
                $request->notes
            );

            return redirect()->route('patient.appointments.confirmation', $appointment->id)
                ->with('success', __('Appointment booked successfully!'));

        } catch (Exception $e) {
            return redirect()->back()
                ->withInput()
                ->with('error', $e->getMessage());
        }
    }

    /**
     * Show success confirmation.
     */
    public function confirmation(int $id): View
    {
        $appointment = Auth::user()->appointments()
            ->with(['provider.user', 'availableTime'])
            ->findOrFail($id);

        return view('patient.appointments.confirmation', compact('appointment'));
    }

    /**
     * Show form to reschedule appointment.
     */
    public function edit(int $id): View
    {
        $appointment = Auth::user()->appointments()
            ->with(['provider.user', 'availableTime'])
            ->findOrFail($id);

        if ($appointment->status === 'cancelled') {
            return redirect()->route('patient.appointments.index')
                ->with('error', __('Cannot reschedule a cancelled appointment.'));
        }

        // Get alternative slots for the same provider
        $alternativeSlots = $this->availableTimeService->getAvailableSlotsForProvider(
            $appointment->provider_id,
            now()->format('Y-m-d'),
            now()->addDays(7)->format('Y-m-d')
        );

        return view('patient.appointments.edit', compact('appointment', 'alternativeSlots'));
    }

    /**
     * Reschedule the appointment.
     */
    public function update(int $id, Request $request): RedirectResponse
    {
        $request->validate([
            'new_available_time_id' => ['required', 'exists:available_times,id'],
        ]);

        try {
            $newAppointment = $this->appointmentService->rescheduleAppointment(
                $id,
                $request->new_available_time_id,
                Auth::id()
            );

            return redirect()->route('patient.appointments.show', $newAppointment->id)
                ->with('success', __('Appointment rescheduled successfully!'));

        } catch (Exception $e) {
            return redirect()->back()
                ->with('error', $e->getMessage());
        }
    }

    /**
     * Cancel/Destroy an appointment.
     */
    public function destroy(int $id): RedirectResponse
    {
        return $this->cancel($id);
    }

    /**
     * Cancel an appointment (Logical delete).
     */
    public function cancel(int $id): RedirectResponse
    {
        try {
            $this->statusService->updateStatus(
                $id,
                'cancelled',
                Auth::id(),
                __('Cancelled by patient.')
            );

            return redirect()->route('patient.appointments.index')
                ->with('success', __('Appointment cancelled successfully.'));

        } catch (Exception $e) {
            return redirect()->back()
                ->with('error', $e->getMessage());
        }
    }
}
