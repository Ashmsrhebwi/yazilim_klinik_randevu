<?php

namespace App\Services;

use App\Models\Appointment;
use App\Models\AppointmentStatusLog;
use App\Models\AvailableTime;
use Illuminate\Support\Facades\DB;
use Exception;

class AppointmentStatusService
{
    public function __construct(
        protected NotificationService $notificationService
    ) {}

    /**
     * Update appointment status with logging and notifications.
     */
    public function updateStatus(int $appointmentId, string $newStatus, int $changedBy, ?string $reason = null): Appointment
    {
        return DB::transaction(function () use ($appointmentId, $newStatus, $changedBy, $reason) {
            $appointment = Appointment::lockForUpdate()->findOrFail($appointmentId);
            $oldStatus = $appointment->status;

            if ($oldStatus === 'cancelled' && $newStatus !== 'cancelled') {
                throw new Exception(__('Cannot reactivate a cancelled appointment.'));
            }

            if ($oldStatus === $newStatus) {
                return $appointment;
            }

            // Update status
            $appointment->update(['status' => $newStatus]);

            // Log change
            AppointmentStatusLog::create([
                'appointment_id' => $appointmentId,
                'old_status' => $oldStatus,
                'new_status' => $newStatus,
                'changed_by' => $changedBy,
                'reason' => $reason,
            ]);

            // Release slot if cancelled
            if ($newStatus === 'cancelled') {
                $appointment->availableTime()->update(['is_available' => true]);
                
                // Notify
                $user = \App\Models\User::find($changedBy);
                $this->notificationService->sendAppointmentCancellation($appointment, $user->name, $reason);
            }

            // Notify on confirmation
            if ($newStatus === 'confirmed' && $oldStatus === 'pending') {
                $this->notificationService->sendAppointmentConfirmation($appointment);
            }

            return $appointment;
        });
    }
}
