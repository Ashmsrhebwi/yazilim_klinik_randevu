<?php

namespace App\Rules;

use App\Models\AvailableTime;
use Carbon\Carbon;
use Closure;
use Illuminate\Contracts\Validation\ValidationRule;

class NotPastDateTime implements ValidationRule
{
    /**
     * Run the validation rule.
     */
    public function validate(string $attribute, mixed $value, Closure $fail): void
    {
        $slot = AvailableTime::find($value);
        if (!$slot) return;

        $slotDateTime = Carbon::parse($slot->date->format('Y-m-d') . ' ' . $slot->start_time);
        
        if ($slotDateTime->isPast()) {
            $fail(__('Cannot book an appointment in the past.'));
        }
    }
}
