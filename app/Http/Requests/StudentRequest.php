<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class StudentRequest extends FormRequest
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
     */
    public function rules(): array
    {
        return [
            'first_name' => 'required|string|max:255',
            'last_name' => 'required|string|max:255',
            'middle_name' => 'nullable|string|max:255',
            'address' => 'required|string|max:500',
            'course' => 'required|string|in:BSIT,BSCS,BSIS,',
            'year_level' => 'required|string|in:1st,2nd,3rd,4th',
            'status' => 'required|boolean',
        ];
    }

    /**
     * Get custom error messages for validation rules.
     */
    public function messages(): array
    {
        return [
            'first_name.required' => 'First name is required.',
            'last_name.required' => 'Last name is required.',
            'address.required' => 'Address is required.',
            'course.required' => 'Please select a course.',
            'course.in' => 'Please select a valid course.',
            'year_level.required' => 'Please select a year level.',
            'year_level.in' => 'Please select a valid year level.',
            'status.required' => 'Status is required.',
        ];
    }
}
