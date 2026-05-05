<?php

namespace App\Rules;

use App\Services\ConflictCheckService;
use Closure;
use Illuminate\Contracts\Validation\ValidationRule;

class SlotIsAvailable implements ValidationRule
{
    /**
     * Run the validation rule.
     */
    public function validate(string $attribute, mixed $value, Closure $fail): void
    {
        $conflictService = app(ConflictCheckService::class);
        
        if (!$conflictService->checkSlotAvailability($value)) {
            $fail(__('The selected time slot is no longer available.'));
        }
    }
}
