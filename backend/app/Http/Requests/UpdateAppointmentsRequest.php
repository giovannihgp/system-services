<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class UpdateAppointmentsRequest extends FormRequest
{
    /**
     * Determine if the user is authorized to make this request.
     */
    public function authorize(): bool
    {
        return true;
    }

    /**
     * Get the validation rules that apply to the request.
     *
     * @return array<string, \Illuminate\Contracts\Validation\ValidationRule|array<mixed>|string>
     */
    public function rules(): array
    {
        return [
            'service_id' => 'required|exists:services,id',
            'client_id' => 'required|exists:users,id',
            'professional_id' => 'required|exists:users,id',
            'date' => 'required|date',
            'start_time' => 'required|time',
            'end_time' => 'required|time',
            'status' => 'in:scheduled,confirmed,cancelled,completed'
        ];
    }
}
