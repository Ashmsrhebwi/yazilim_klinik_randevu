<?php

namespace App\Services;

use App\Models\Appointment;
use App\Notifications\AppointmentConfirmed;
use App\Notifications\AppointmentCancelled;
use App\Notifications\AppointmentReminder;
use Illuminate\Support\Facades\Notification;

class NotificationService
{
    /**
     * Send confirmation notification to patient.
     */
    public function sendAppointmentConfirmation(Appointment $appointment): void
    {
        $appointment->user->notify(new AppointmentConfirmed($appointment));
    }

    /**
     * Send cancellation notification to both patient and provider.
     */
    public function sendAppointmentCancellation(Appointment $appointment, string $cancelledBy, ?string $reason = null): void
    {
        $notification = new AppointmentCancelled($appointment, $cancelledBy, $reason);
        
        $appointment->user->notify($notification);
        $appointment->provider->user->notify($notification);
    }

    /**
     * Send reminder to patient.
     */
    public function sendAppointmentReminder(Appointment $appointment): void
    {
        $appointment->user->notify(new AppointmentReminder($appointment));
    }
}
