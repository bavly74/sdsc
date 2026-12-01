<?php

namespace Modules\Basicdata\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class StudentUpdate extends FormRequest
{
    /**
     * Get the validation rules that apply to the request.
     *
     * @return array
     */
    public function rules()
    {
        return [
            'name' => 'required|string|max:255',
            'birth_date' => 'nullable|date',

            'national_id' => [
                'required',
                'string',
                'size:14',
                Rule::unique('students', 'national_id')->ignore($this->route('student')),
            ],

            'gender' => 'required|in:male,female',

            'faculty_id' => 'required|exists:faculties,id',
            'department_id' => 'nullable|exists:departments,id',

            'phone' => 'required|string',
            'email' => 'nullable|email',

            'disability_type' => 'required|array|min:1',
            'disability_type.*' => 'string',

            'use_wheelchair' => 'nullable|boolean',

            'wheelchair_type' => [
                'nullable',
                'required_if:use_wheelchair,1',
                'in:كهربائي,عادي',
            ],

            'use_device' => 'nullable|array',
            'use_device.*' => 'string',

            'use_white_stick' => 'nullable|boolean',

            'national_id_image' => 'nullable|file|mimes:jpg,jpeg,png,pdf|max:5120',
            'service_image' => 'nullable|file|mimes:jpg,jpeg,png,pdf|max:5120',
            'medical_report_image' => 'nullable|file|mimes:jpg,jpeg,png,pdf|max:5120',
            'psychological_report_image' => 'nullable|file|mimes:jpg,jpeg,png,pdf|max:5120',
            'iq_test_image' => 'nullable|file|mimes:jpg,jpeg,png,pdf|max:5120',
        ];
    }

    /**
     * Determine if the user is authorized to make this request.
     *
     * @return bool
     */
    public function authorize()
    {
        return true;
    }
}
