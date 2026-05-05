<?php

namespace App\Services;

use App\Models\Appointment;
use App\Models\AvailableTime;
use Carbon\Carbon;
use Exception;

class ConflictCheckService
{
    /**
     * Check if a specific slot is available for booking.
     */
    public function checkSlotAvailability(int $availableTimeId): bool
    {
        $slot = AvailableTime::with('appointment')->find($availableTimeId);

        if (!$slot) {
            return false;
        }

        return $slot->is_available && (!$slot->appointment || $slot->appointment->status === 'cancelled');
    }

    /**
     * Check if a patient has a conflicting appointment at the same time.
     */
    public function checkPatientConflict(int $userId, string $date, string $startTime, string $endTime): ?Appointment
    {
        return Appointment::where('user_id', $userId)
            ->whereIn('status', ['pending', 'confirmed'])
            ->whereHas('availableTime', function ($q) use ($date, $startTime, $endTime) {
                $q->whereDate('date', $date)
                  ->where('start_time', '<', $endTime)
                  ->where('end_time', '>', $startTime);
            })
            ->first();
    }

    /**
     * Check if a provider has overlapping slots.
     */
    public function checkProviderConflict(int $providerId, string $date, string $startTime, string $endTime, ?int $excludeSlotId = null): bool
    {
        $query = AvailableTime::where('provider_id', $providerId)
            ->whereDate('date', $date)
            ->where('start_time', '<', $endTime)
            ->where('end_time', '>', $startTime);

        if ($excludeSlotId) {
            $query->where('id', '!=', $excludeSlotId);
        }

        return $query->exists();
    }

    /**
     * Validate all booking rules for a patient and slot.
     */
    public function validateBookingRules(int $userId, int $availableTimeId): array
    {
        $slot = AvailableTime::find($availableTimeId);

        if (!$slot) {
            return ['valid' => false, 'error' => __('Time slot not found.')];
        }

        // 1. Slot availability
        if (!$this->checkSlotAvailability($availableTimeId)) {
            return ['valid' => false, 'error' => __('This time slot is no longer available.')];
        }

        // 2. Past time check
        $slotDateTime = Carbon::parse($slot->date->format('Y-m-d') . ' ' . $slot->start_time);
        if ($slotDateTime->isPast()) {
            return ['valid' => false, 'error' => __('Cannot book an appointment in the past.')];
        }

        // 3. Advance booking limit (60 days)
        if ($slot->date->gt(now()->addDays(60))) {
            return ['valid' => false, 'error' => __('Appointments can only be booked up to 60 days in advance.')];
        }

        // 4. Patient conflict
        $conflict = $this->checkPatientConflict($userId, $slot->date->format('Y-m-d'), $slot->start_time, $slot->end_time);
        if ($conflict) {
            return ['valid' => false, 'error' => __('You already have another appointment at this time.')];
        }

        return ['valid' => true];
    }
}
