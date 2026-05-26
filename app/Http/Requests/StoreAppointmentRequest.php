<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class StoreAppointmentRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'doctor_id'       => 'nullable|exists:doctors,id',
            'doctor_name'     => 'required|string|max:255',
            'specialization'  => 'required|string|max:255',
            'appointment_date'=> 'required|string|max:100',
            'status'          => 'sometimes|string|in:Confirmed,Pending,Cancelled',
        ];
    }

    public function messages(): array
    {
        return [
            'doctor_name.required'      => 'Doctor name is required.',
            'specialization.required'   => 'Specialization is required.',
            'appointment_date.required' => 'Appointment date is required.',
        ];
    }
}
