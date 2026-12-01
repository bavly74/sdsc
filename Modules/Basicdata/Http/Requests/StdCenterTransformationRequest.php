<?php
namespace Modules\Basicdata\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class StdCenterTransformationRequest extends FormRequest
{
    public function authorize()
    {
        // Allow all users to use this request.
        return true;
    }

    public function rules()
    {
        $rules = [
            'date' => 'required|date',
            'organization'=>'required',
            'organization_action' => 'required',
            'transformation_file' => 'required|mimes:pdf,jpg,png,jpeg'
        ];


        return $rules;
    }

}
