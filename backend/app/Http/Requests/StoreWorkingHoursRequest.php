<?php

namespace App\Http\Requests;

use App\Rules\FutureDate;
use Illuminate\Foundation\Http\FormRequest;

class StoreWorkingHoursRequest extends FormRequest
{
    /**
     * Get the validation rules that apply to the request.
     */
    public function rules(): array
    {
        return [
            'start_date'    => ['required', 'date', 'after_or_equal:today', new FutureDate],
            'end_date'      => ['required', 'date', 'after_or_equal:start_date'],
            'days_of_week'  => ['required', 'array', 'min:1'],
            'days_of_week.*' => ['integer', 'between:0,6'],
            'start_time'    => ['required', 'date_format:H:i'],
            'end_time'      => ['required', 'date_format:H:i', 'after:start_time'],
            'slot_duration' => ['required', 'in:15,30,60'],
        ];
    }

    /**
     * Get custom messages for validator errors.
     */
    public function messages(): array
    {
        return [
            'start_date.required' => 'Başlangıç tarihi gereklidir.',
            'end_date.required' => 'Bitiş tarihi gereklidir.',
            'days_of_week.required' => 'En az bir gün seçmelisiniz.',
            'start_time.required' => 'Başlangıç saati gereklidir.',
            'end_time.required' => 'Bitiş saati gereklidir.',
            'end_time.after' => 'Bitiş saati başlangıç saatinden sonra olmalıdır.',
            'slot_duration.required' => 'Randevu süresi seçilmelidir.',
        ];
    }
}
