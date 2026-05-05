<?php

namespace App\Http\Requests;

use App\Rules\NoPatientConflict;
use App\Rules\NotPastDateTime;
use App\Rules\SlotIsAvailable;
use Illuminate\Foundation\Http\FormRequest;

class StoreAppointmentRequest extends FormRequest
{
    /**
     * Get the validation rules that apply to the request.
     */
    public function rules(): array
    {
        return [
            'available_time_id' => [
                'required', 
                'exists:available_times,id',
                new SlotIsAvailable,
                new NoPatientConflict,
                new NotPastDateTime,
            ],
            'notes' => ['nullable', 'string', 'max:500'],
        ];
    }

    /**
     * Get custom messages for validator errors.
     */
    public function messages(): array
    {
        return [
            'available_time_id.required' => 'Lütfen bir zaman dilimi seçiniz.',
            'available_time_id.exists' => 'Seçilen zaman dilimi geçersiz.',
            'notes.max' => 'Not alanı en fazla 500 karakter olabilir.',
        ];
    }
}
