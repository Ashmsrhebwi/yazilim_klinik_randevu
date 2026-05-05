<?php

namespace App\Rules;

use Closure;
use Illuminate\Contracts\Validation\ValidationRule;

class ValidTurkishPhone implements ValidationRule
{
    /**
     * Run the validation rule.
     * Validates: 05XXXXXXXXX, 5XXXXXXXXX, +905XXXXXXXXX
     */
    public function validate(string $attribute, mixed $value, Closure $fail): void
    {
        $pattern = '/^((\+90)|(0))?5[0-9]{9}$/';
        
        if (!preg_match($pattern, $value)) {
            $fail('Lütfen geçerli bir Türkiye telefon numarası giriniz (örn: 05XXXXXXXXX).');
        }
    }
}
