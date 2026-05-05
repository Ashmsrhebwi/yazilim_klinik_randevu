<?php

namespace App\Services;

use App\Models\Appointment;
use Carbon\Carbon;
use Illuminate\Support\Facades\DB;
use Illuminate\Pagination\LengthAwarePaginator;

class ProviderAppointmentService
{
    /**
     * Get filtered appointments for a provider.
     */
    public function getProviderAppointments(int $providerId, array $filters = []): LengthAwarePaginator
    {
        $query = Appointment::where('appointments.provider_id', $providerId)
            ->with(['user', 'availableTime'])
            ->join('available_times', 'appointments.available_time_id', '=', 'available_times.id')
            ->select('appointments.*')
            ->orderBy('available_times.date', 'desc')
            ->orderBy('available_times.start_time', 'desc');

        if (!empty($filters['search'])) {
            $search = $filters['search'];
            $query->whereHas('user', function ($q) use ($search) {
                $q->where('name', 'like', "%{$search}%");
            });
        }

        if (!empty($filters['status'])) {
            $query->where('appointments.status', $filters['status']);
        }

        if (!empty($filters['start_date'])) {
            $query->whereHas('availableTime', fn($q) => $q->whereDate('available_times.date', '>=', $filters['start_date']));
        }

        if (!empty($filters['end_date'])) {
            $query->whereHas('availableTime', fn($q) => $q->whereDate('available_times.date', '<=', $filters['end_date']));
        }

        return $query->paginate(20);
    }

    /**
     * Get today's appointments for a provider.
     */
    public function getTodayAppointments(int $providerId)
    {
        return Appointment::where('appointments.provider_id', $providerId)
            ->with(['user', 'availableTime'])
            ->whereHas('availableTime', fn($q) => $q->whereDate('available_times.date', Carbon::today()))
            ->where('appointments.status', '!=', 'cancelled')
            ->join('available_times', 'appointments.available_time_id', '=', 'available_times.id')
            ->select('appointments.*')
            ->orderBy('available_times.start_time', 'asc')
            ->get();
    }

    /**
     * Get upcoming appointments for a provider.
     */
    public function getUpcomingAppointments(int $providerId, int $days = 7)
    {
        return Appointment::where('appointments.provider_id', $providerId)
            ->with(['user', 'availableTime'])
            ->whereHas('availableTime', function ($q) use ($days) {
                $q->whereBetween('available_times.date', [Carbon::tomorrow(), Carbon::today()->addDays($days)]);
            })
            ->where('appointments.status', 'confirmed')
            ->join('available_times', 'appointments.available_time_id', '=', 'available_times.id')
            ->select('appointments.*')
            ->orderBy('available_times.date', 'asc')
            ->orderBy('available_times.start_time', 'asc')
            ->limit(10)
            ->get();
    }

    /**
     * Get comprehensive statistics for the provider.
     */
    public function getProviderStatistics(int $providerId): array
    {
        $baseQuery = Appointment::where('appointments.provider_id', $providerId);
        $total = (clone $baseQuery)->count();
        $completed = (clone $baseQuery)->where('appointments.status', 'completed')->count();

        return [
            'total' => $total,
            'total_patients' => (clone $baseQuery)->distinct('appointments.user_id')->count('appointments.user_id'),
            'today_count' => (clone $baseQuery)->whereHas('availableTime', fn($q) => $q->whereDate('available_times.date', Carbon::today()))->count(),
            'week_count' => (clone $baseQuery)->whereHas('availableTime', fn($q) => $q->whereBetween('available_times.date', [Carbon::today(), Carbon::today()->addDays(7)]))->count(),
            'upcoming_count' => (clone $baseQuery)->where('appointments.status', 'confirmed')
                ->whereHas('availableTime', fn($q) => $q->whereDate('available_times.date', '>', Carbon::today()))->count(),
            'unique_patients' => (clone $baseQuery)->distinct('appointments.user_id')->count('appointments.user_id'),
            'completed' => $completed,
            'completed_count' => $completed,
            'cancelled' => (clone $baseQuery)->where('appointments.status', 'cancelled')->count(),
            'cancelled_count' => (clone $baseQuery)->where('appointments.status', 'cancelled')->count(),
            'confirmed' => (clone $baseQuery)->where('appointments.status', 'confirmed')->count(),
            'confirmed_count' => (clone $baseQuery)->where('appointments.status', 'confirmed')->count(),
            'completion_rate' => $total > 0 ? round(($completed / $total) * 100, 1) : 0,
        ];
    }
}
