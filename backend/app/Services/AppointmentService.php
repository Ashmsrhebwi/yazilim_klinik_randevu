<?php

namespace App\Services;

use App\Models\Appointment;
use App\Models\AvailableTime;
use App\Services\ConflictCheckService;
use Illuminate\Support\Facades\DB;
use Exception;

class AppointmentService
{
    public function __construct(
        protected ConflictCheckService $conflictService
    ) {}

    /**
     * Create an appointment with strict concurrency control.
     * 
     * @throws Exception
     */
    public function createAppointment(int $userId, int $availableTimeId, ?string $notes = null): Appointment
    {
        return DB::transaction(function () use ($userId, $availableTimeId, $notes) {
            // 1. Validate all rules
            $validation = $this->conflictService->validateBookingRules($userId, $availableTimeId);
            if (!$validation['valid']) {
                throw new Exception($validation['error']);
            }

            // 2. Lock the slot for update to prevent race conditions
            $slot = AvailableTime::where('id', $availableTimeId)
                ->lockForUpdate()
                ->first();

            // 5. Create appointment
            $appointment = Appointment::create([
                'user_id' => $userId,
                'provider_id' => $slot->provider_id,
                'available_time_id' => $availableTimeId,
                'status' => 'confirmed',
                'notes' => $notes,
            ]);

            // 6. Mark slot as unavailable
            $slot->update(['is_available' => false]);

            return $appointment;
        });
    }

    /**
     * Cancel an appointment and release the slot.
     */
    public function cancelAppointment(int $appointmentId, int $userId): bool
    {
        return DB::transaction(function () use ($appointmentId, $userId) {
            $appointment = Appointment::where('id', $appointmentId)
                ->where('user_id', $userId)
                ->lockForUpdate()
                ->firstOrFail();

            if ($appointment->status === 'cancelled') {
                return true;
            }

            // Prevent cancelling past appointments
            if ($appointment->availableTime->date->isPast() && !$appointment->availableTime->date->isToday()) {
                throw new Exception(__('Cannot cancel past appointments.'));
            }

            $appointment->update(['status' => 'cancelled']);

            $slot = AvailableTime::where('id', $appointment->available_time_id)
                ->lockForUpdate()
                ->first();

            if ($slot) {
                $slot->update(['is_available' => true]);
            }

            return true;
        });
    }

    /**
     * Reschedule an appointment to a new time slot.
     * 
     * @throws Exception
     */
    public function rescheduleAppointment(int $appointmentId, int $newAvailableTimeId, int $userId): Appointment
    {
        return DB::transaction(function () use ($appointmentId, $newAvailableTimeId, $userId) {
            $oldAppointment = Appointment::where('id', $appointmentId)
                ->where('user_id', $userId)
                ->lockForUpdate()
                ->firstOrFail();

            if ($oldAppointment->status === 'cancelled') {
                throw new Exception(__('Cannot reschedule a cancelled appointment.'));
            }

            // 1. Create new appointment (this handles locking and availability check)
            $newAppointment = $this->createAppointment($userId, $newAvailableTimeId, $oldAppointment->notes);

            // 2. Cancel old appointment and free its slot
            $oldAppointment->update(['status' => 'cancelled']);
            $oldSlot = AvailableTime::find($oldAppointment->available_time_id);
            if ($oldSlot) {
                $oldSlot->update(['is_available' => true]);
            }

            return $newAppointment;
        });
    }

    /**
     * Get statistics for the patient dashboard.
     */
    public function getPatientStatistics(int $userId): array
    {
        return \Illuminate\Support\Facades\Cache::remember("patient_stats_{$userId}", 900, function () use ($userId) {
            $today = \Carbon\Carbon::today();

            $stats = [
                'total' => Appointment::where('user_id', $userId)->count(),
                'upcoming' => Appointment::where('user_id', $userId)
                    ->where('status', 'confirmed')
                    ->whereHas('availableTime', fn($q) => $q->where('date', '>=', $today))
                    ->count(),
                'completed' => Appointment::where('user_id', $userId)
                    ->where('status', 'confirmed')
                    ->whereHas('availableTime', fn($q) => $q->where('date', '<', $today))
                    ->count(),
                'cancelled' => Appointment::where('user_id', $userId)
                    ->where('status', 'cancelled')
                    ->count(),
            ];

            // Most visited providers
            $stats['topProviders'] = Appointment::where('user_id', $userId)
                ->with('provider.user')
                ->select('provider_id', DB::raw('count(*) as total'))
                ->groupBy('provider_id')
                ->orderByDesc('total')
                ->limit(3)
                ->get();

            // Monthly data for chart (last 6 months)
            $monthlyData = [];
            for ($i = 5; $i >= 0; $i--) {
                $month = \Carbon\Carbon::today()->subMonths($i);
                $count = Appointment::where('user_id', $userId)
                    ->whereHas('availableTime', function($q) use ($month) {
                        $q->whereYear('date', $month->year)
                          ->whereMonth('date', $month->month);
                    })
                    ->count();
                
                $monthlyData[] = [
                    'label' => $month->format('M'),
                    'count' => $count
                ];
            }
            $stats['monthlyData'] = $monthlyData;

            return $stats;
        });
    }

    /**
     * Filter appointment history with advanced options.
     */
    public function filterHistory(int $userId, array $filters): \Illuminate\Contracts\Pagination\LengthAwarePaginator
    {
        $query = Appointment::where('appointments.user_id', $userId)
            ->with(['provider.user', 'availableTime'])
            ->join('available_times', 'appointments.available_time_id', '=', 'available_times.id')
            ->select('appointments.*')
            ->orderBy('available_times.date', 'desc');

        if (!empty($filters['search'])) {
            $search = $filters['search'];
            $query->whereHas('provider.user', function($q) use ($search) {
                $q->where('name', 'like', "%{$search}%");
            })->orWhereHas('provider', function($q) use ($search) {
                $q->where('clinic_name', 'like', "%{$search}%");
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

        return $query->paginate(15);
    }
}
