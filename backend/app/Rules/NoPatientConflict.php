<?php

namespace App\Rules;

use App\Models\AvailableTime;
use App\Services\ConflictCheckService;
use Closure;
use Illuminate\Contracts\Validation\ValidationRule;
use Illuminate\Support\Facades\Auth;

class NoPatientConflict implements ValidationRule
{
    /**
     * Run the validation rule.
     */
    public function validate(string $attribute, mixed $value, Closure $fail): void
    {
        $slot = AvailableTime::find($value);
        if (!$slot) return;

        $conflictService = app(ConflictCheckService::class);
        $conflict = $conflictService->checkPatientConflict(
            Auth::id(),
            $slot->date->format('Y-m-d'),
            $slot->start_time,
            $slot->end_time
        );

        if ($conflict) {
            $fail(__('You already have another appointment at this time.'));
        }
    }
}
