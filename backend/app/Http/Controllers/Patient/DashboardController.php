<?php

namespace App\Http\Controllers\Patient;

use App\Http\Controllers\Controller;
use App\Services\AppointmentService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\View\View;
use Carbon\Carbon;

class DashboardController extends Controller
{
    public function __construct(
        protected AppointmentService $appointmentService
    ) {}

    /**
     * Display the patient dashboard with statistics.
     */
    public function index(): View
    {
        $user = Auth::user();
        $userId = $user->id;
        $stats = $this->appointmentService->getPatientStatistics($userId);
        
        $nextAppointment = $user->appointments()
            ->with(['provider.user', 'availableTime'])
            ->where('status', 'confirmed')
            ->whereHas('availableTime', fn($q) => $q->where('date', '>=', Carbon::today()))
            ->join('available_times', 'appointments.available_time_id', '=', 'available_times.id')
            ->select('appointments.*')
            ->orderBy('available_times.date', 'asc')
            ->orderBy('available_times.start_time', 'asc')
            ->first();

        $recentAppointments = $user->appointments()
            ->with(['provider.user', 'availableTime'])
            ->orderBy('created_at', 'desc')
            ->limit(5)
            ->get();

        // Generate chart data for the last 7 days
        $chartData = ['labels' => [], 'values' => []];
        for ($i = 6; $i >= 0; $i--) {
            $date = Carbon::today()->subDays($i);
            $chartData['labels'][] = $date->format('d M');
            $chartData['values'][] = $user->appointments()
                ->whereHas('availableTime', fn($q) => $q->whereDate('date', $date))
                ->count();
        }

        return view('patient.dashboard', compact('stats', 'nextAppointment', 'recentAppointments', 'chartData'));
    }
}
