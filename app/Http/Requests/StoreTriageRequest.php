<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class StoreTriageRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'patient_name' => 'required|string|max:255',
            'condition'    => 'nullable|string|max:500',
            'severity'     => 'required|integer|between:1,4',
        ];
    }

    public function messages(): array
    {
        return [
            'patient_name.required' => 'Patient name is required.',
            'severity.required'     => 'Severity level is required.',
            'severity.between'      => 'Severity must be between 1 (Life-Threatening) and 4 (Minor).',
        ];
    }
}
