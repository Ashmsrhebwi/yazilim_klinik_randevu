<?php

namespace App\Http\Controllers\Patient;

use App\Http\Controllers\Controller;
use App\Services\AppointmentService;
use App\Models\Provider;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\View\View;

class AppointmentHistoryController extends Controller
{
    public function __construct(
        protected AppointmentService $appointmentService
    ) {}

    /**
     * Display a filtered listing of the appointment history.
     */
    public function index(Request $request): View
    {
        $filters = $request->only(['search', 'status', 'start_date', 'end_date']);
        $appointments = $this->appointmentService->filterHistory(Auth::id(), $filters);
        
        return view('patient.appointments.history', compact('appointments'));
    }
}
