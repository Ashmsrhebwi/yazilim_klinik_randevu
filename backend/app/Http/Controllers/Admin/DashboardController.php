<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\User;
use App\Models\Appointment;
use Carbon\Carbon;
use Illuminate\View\View;

class DashboardController extends Controller
{
    public function index(): View
    {
        $today = Carbon::today();

        $stats = [
            'total_patients' => User::where('role', 'patient')->count(),
            'total_providers' => User::where('role', 'provider')->count(),
            'appointments_today' => Appointment::whereHas('availableTime', fn($q) => $q->where('date', $today))->count(),
            'pending_appointments' => Appointment::where('status', 'pending')->count(),
            'confirmed_appointments' => Appointment::where('status', 'confirmed')->count(),
            'completion_rate' => $this->calculateCompletionRate(),
        ];

        $recentAppointments = Appointment::with(['user', 'provider.user', 'availableTime'])
            ->latest()
            ->limit(10)
            ->get();

        return view('admin.dashboard', compact('stats', 'recentAppointments'));
    }

    private function calculateCompletionRate(): float
    {
        $total = Appointment::whereNotIn('status', ['cancelled'])->count();
        if ($total === 0) return 0;

        $completed = Appointment::where('status', 'completed')->count();
        return round(($completed / $total) * 100, 1);
    }
}
