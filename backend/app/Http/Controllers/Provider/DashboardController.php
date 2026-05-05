<?php

namespace App\Http\Controllers\Provider;

use App\Http\Controllers\Controller;
use App\Services\ProviderAppointmentService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\View\View;

class DashboardController extends Controller
{
    public function __construct(
        protected ProviderAppointmentService $appointmentService
    ) {}

    /**
     * Display the provider dashboard with statistics and today's schedule.
     */
    public function index(): View
    {
        $provider = Auth::user()->provider;

        if (! $provider) {
            abort(403, 'Unauthorized action.');
        }

        $providerId = $provider->id;
        
        $stats = $this->appointmentService->getProviderStatistics($providerId);
        $todayAppointments = $this->appointmentService->getTodayAppointments($providerId);
        $upcomingAppointments = $this->appointmentService->getUpcomingAppointments($providerId);

        return view('provider.dashboard', compact('stats', 'todayAppointments', 'upcomingAppointments'));
    }
}
