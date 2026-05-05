<?php

namespace App\Notifications;

use App\Models\Appointment;
use Illuminate\Bus\Queueable;
use Illuminate\Notifications\Notification;
use Illuminate\Notifications\Messages\MailMessage;

class AppointmentConfirmed extends Notification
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
            'title' => __('Appointment Confirmed'),
            'message' => __('Your appointment with :provider on :date at :time has been confirmed.', [
                'provider' => $this->appointment->provider->user->name,
                'date' => $this->appointment->availableTime->date->format('M j, Y'),
                'time' => $this->appointment->availableTime->start_time,
            ]),
            'action_url' => route('patient.appointments.show', $this->appointment->id),
            'type' => 'success'
        ];
    }
}
