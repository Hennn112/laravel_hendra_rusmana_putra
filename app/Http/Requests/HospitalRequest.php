<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class HospitalRequest extends FormRequest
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
            'hospital_name' => 'required|string|max:255',
            'hospital_address' => 'required|string|max:255',
            'email' => 'required|email|max:255|unique:hospitals,email',
            'hospital_phone_number' => 'required|string|max:20|unique:hospitals,hospital_phone_number',
        ];
    }
}
