<?php

namespace App\Rules;

use Carbon\Carbon;
use Closure;
use Illuminate\Contracts\Validation\ValidationRule;

class MaxAdvanceBooking implements ValidationRule
{
    public function __construct(protected int $days = 60) {}

    /**
     * Run the validation rule.
     */
    public function validate(string $attribute, mixed $value, Closure $fail): void
    {
        if (Carbon::parse($value)->gt(now()->addDays($this->days))) {
            $fail("Maksimum {$this->days} gün sonrası için randevu alabilirsiniz.");
        }
    }
}
