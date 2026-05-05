<?php

namespace App\Policies;

use App\Models\AvailableTime;
use App\Models\User;

class AvailableTimePolicy
{
    /**
     * Determine whether the user can create available times.
     */
    public function create(User $user): bool
    {
        return $user->role === 'provider';
    }

    /**
     * Determine whether the user can update the available time.
     */
    public function update(User $user, AvailableTime $availableTime): bool
    {
        return $user->role === 'provider' && $user->id === $availableTime->provider->user_id;
    }

    /**
     * Determine whether the user can delete the available time.
     */
    public function delete(User $user, AvailableTime $availableTime): bool
    {
        return $user->role === 'provider' && 
               $user->id === $availableTime->provider->user_id && 
               !$availableTime->appointment; // Cannot delete if booked
    }
}
