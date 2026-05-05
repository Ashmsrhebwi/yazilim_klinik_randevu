<?php

namespace App\Policies;

use App\Models\Appointment;
use App\Models\User;

class AppointmentPolicy
{
    /**
     * Determine whether the user can view the appointment.
     */
    public function view(User $user, Appointment $appointment): bool
    {
        // Patient can view their own, Provider can view their own
        return $user->id === $appointment->user_id || 
               ($user->role === 'provider' && $user->id === $appointment->provider->user_id);
    }

    /**
     * Determine whether the user can create appointments.
     */
    public function create(User $user): bool
    {
        return $user->role === 'patient';
    }

    /**
     * Determine whether the user can update the appointment (e.g. status).
     */
    public function update(User $user, Appointment $appointment): bool
    {
        // Patient can update their own (if confirmed), Provider can update their own
        return $user->id === $appointment->user_id || 
               ($user->role === 'provider' && $user->id === $appointment->provider->user_id);
    }

    /**
     * Determine whether the user can cancel the appointment.
     */
    public function cancel(User $user, Appointment $appointment): bool
    {
        return $user->id === $appointment->user_id || 
               ($user->role === 'provider' && $user->id === $appointment->provider->user_id);
    }
}
