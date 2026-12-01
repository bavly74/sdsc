<?php
namespace Modules\Basicdata\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class StdHospitalVisitsRequest extends FormRequest
{
    public function authorize()
    {
        // Allow all users to use this request.
        return true;
    }

    public function rules()
    {
        // Define base validation rules.
        $rules = [
            'date' => 'required|date',
            'clinic_name'=>'required' ,
            'doctor_name'=>'required' ,
            'visit_type'=>'required|in:1,2',
            'consultation' => 'required_if:visit_type,1' ,
            'medicines' => 'required_if:visit_type,1' ,
            'status' => 'required_if:visit_type,1' ,
            'case_follow_up_procedures' => 'required_if:visit_type,1' ,
            'tests_required_for_follow_up' => 'required_if:visit_type,1' ,
            'next_visit' => 'required_if:visit_type,1|numeric' ,
            'transformation_clinic_name'=>'required_if:visit_type,2|string',
            'reports.*'=>'required_if:visit_type,1|image|mimes:jpg,jpeg,png|max:2048',
            'prescriptions.*'=>'required_if:visit_type,1|image|mimes:jpg,jpeg,png|max:2048',
            'rays.*' => 'image|mimes:jpg,jpeg,png|max:2048',
            'analysis.*' => 'image|mimes:jpg,jpeg,png|max:2048',
            'other.*' => 'image|mimes:jpg,jpeg,png|max:2048',
        ];

        return $rules;
    }


}
