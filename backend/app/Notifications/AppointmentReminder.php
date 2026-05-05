<?php

namespace App\Notifications;

use App\Models\Appointment;
use Illuminate\Bus\Queueable;
use Illuminate\Notifications\Notification;

class AppointmentReminder extends Notification
{
    use Queueable;

    public function __construct(protected Appointment $appointment) {}

    public function via(object $notifiable): array
    {
        return ['database'];
    }

    public function toArray(object $notifiable): array
    {
        return [
            'appointment_id' => $this->appointment->id,
            'title' => __('Appointment Reminder'),
            'message' => __('Reminder: You have an appointment tomorrow at :time with :provider.', [
                'time' => $this->appointment->availableTime->start_time,
                'provider' => $this->appointment->provider->user->name,
            ]),
            'action_url' => route('patient.appointments.show', $this->appointment->id),
            'type' => 'info'
        ];
    }
}
