<?php

namespace App\Notifications;

use App\Models\Appointment;
use Illuminate\Bus\Queueable;
use Illuminate\Notifications\Notification;

class AppointmentCancelled extends Notification
{
    use Queueable;

    public function __construct(
        protected Appointment $appointment,
        protected string $cancelledBy,
        protected ?string $reason = null
    ) {}

    public function via(object $notifiable): array
    {
        return ['database'];
    }

    public function toArray(object $notifiable): array
    {
        return [
            'appointment_id' => $this->appointment->id,
            'title' => __('Appointment Cancelled'),
            'message' => __('Appointment on :date at :time was cancelled by :by.', [
                'date' => $this->appointment->availableTime->date->format('M j, Y'),
                'time' => $this->appointment->availableTime->start_time,
                'by' => $this->cancelledBy,
            ]) . ($this->reason ? ' ' . __('Reason: :reason', ['reason' => $this->reason]) : ''),
            'type' => 'danger'
        ];
    }
}
