<?php

namespace App\Http\Controllers\Provider;

use App\Http\Controllers\Controller;
use App\Models\Appointment;
use App\Services\ProviderAppointmentService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\View\View;

class AppointmentController extends Controller
{
    public function __construct(
        protected ProviderAppointmentService $appointmentService,
        protected \App\Services\AppointmentStatusService $statusService
    ) {}

    /**
     * Display a listing of the provider's appointments.
     */
    public function index(Request $request): View
    {
        $providerId = Auth::user()->provider->id;
        $filters = $request->only(['search', 'status', 'start_date', 'end_date']);
        
        $appointments = $this->appointmentService->getProviderAppointments($providerId, $filters);

        return view('provider.appointments.index', compact('appointments'));
    }

    /**
     * Display the specified appointment.
     */
    public function show(int $id): View
    {
        $providerId = Auth::user()->provider->id;
        $appointment = Appointment::where('provider_id', $providerId)
            ->with(['user', 'availableTime'])
            ->findOrFail($id);

        return view('provider.appointments.show', compact('appointment'));
    }

    /**
     * Update the status of an appointment.
     */
    public function updateStatus(int $id, Request $request): RedirectResponse
    {
        $request->validate([
            'status' => ['required', 'in:confirmed,completed,cancelled'],
        ]);

        $providerId = Auth::user()->provider->id;
        
        try {
            $this->statusService->updateStatus(
                $id,
                $request->status,
                Auth::id()
            );

            return back()->with('success', __('Appointment status updated successfully.'));
        } catch (\Exception $e) {
            return back()->with('error', $e->getMessage());
        }
    }
}
