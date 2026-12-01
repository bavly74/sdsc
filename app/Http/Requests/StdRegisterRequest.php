<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;


class StdRegisterRequest extends FormRequest
{
    /**
     * Determine if the user is authorized to make this request.
     *
     * @return bool
     */
    public function authorize()
    {
        return true;
    }

    /**
     * Get the validation rules that apply to the request.
     *
     * @return array
     */
    public function rules()
    {
        return [
            'name' => [
                'required',
                'string',
                'max:255',
            ],

            'birth_date' => [
                'required',
                'date',
            ],

            'high_school_type'=> [
                'required',
                'string',
                'max:255',
            ],

            
            'faculty_id' => [
                'required',
                'exists:faculties,id',
            ],

            'department_id'=> [
                'required',
                'exists:departments,id',
            ],

            'level' => [
                'required',
                'string',
                'max:100',
            ],

            'national_id' => [
                'required',
                'digits:14',
                'unique:students,national_id'
            ],

            'phone' => [
                'required',
                'regex:/^01[0-9]{9}$/',
            ],

            'parent_phone' => [
                'required',
                'regex:/^01[0-9]{9}$/',
            ],

            'gender' => [
                'required',
                'in:male,female',
            ],

            'high_school_degree' => [
                'required',
                'numeric',
                'min:0',
            ],

            'disability_type' => [
                'required',
                'array',
                'min:1',
            ],

            'disability_type.*' => [
                'in:حركية,سمعية,بصرية,ذهنية,امراض دم,اعاقات متعددة,صعوبات تعلم,نفسية,امراض مزمنة,امراض قلب,امراض مناعة,توحد,ADHD,اورام,اخري',
            ],

            'use_wheelchair' => [
                'nullable',
                Rule::requiredIf(
                    in_array('حركية', $this->disability_type ?? [])
                ),
            ],
            'wheelchair_type'=>[
                'nullable' ,
                Rule::requiredIf($this->use_wheelchair == 1)
            ],

            'use_device' => ['nullable', 'array'],
            'use_device.*' => ['string'],

            'use_white_stick' => [
                'nullable',
                Rule::requiredIf(
                    in_array('بصرية', $this->disability_type ?? [])
                ),
            ],

            'disability_description' => [
                'nullable',
                'string',
                'max:2000',
            ],

            'availability_services' => [
                'nullable',
                'string',
                'max:2000',
            ],

            // Attachments
            'national_id_image' => [
                'required',
                'file',
                'mimes:jpg,jpeg,png,pdf',
                'max:5120',
            ],

            'service_image' => [
                'nullable',
                'file',
                'mimes:jpg,jpeg,png,pdf',
                'max:5120',
            ],

            'medical_report_image' => [
                'required',
                'file',
                'mimes:jpg,jpeg,png,pdf',
                'max:5120',
            ],

            'psychological_report_image' => [
                'nullable',
                'file',
                'mimes:jpg,jpeg,png,pdf',
                'max:5120',
            ],

            'iq_test_image' => [
                'nullable',
                'file',
                'mimes:jpg,jpeg,png,pdf',
                'max:5120',
            ],
            'declaration' => ['required', 'accepted'],
        ];
    }
}
