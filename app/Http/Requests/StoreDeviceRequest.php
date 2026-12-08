<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class StoreDeviceRequest extends FormRequest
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
            'device_id' => [
                'required',
                'integer',
                'exists:devices,id',
            ],
            'reason' => [
                'required',
                'string',
                'max:255',
            ],
            'used_before' => [
                'required',
                'boolean',
            ],
            'medical_report_file' => [
                'nullable',
                'file',
                'mimes:pdf,jpg,jpeg,png',
                'max:5120',
            ],
            'specialist_file' => [
                'nullable',
                'file',
                'mimes:pdf,jpg,jpeg,png',
                'max:5120',
            ],
        ];
    }

    /**
     * Get custom validation error messages.
     *
     * @return array
     */
    public function messages()
    {
        return [
            'device_id.required' => 'يرجى اختيار الجهاز المطلوب',
            'device_id.integer' => 'الجهاز المختار غير صالح',
            'device_id.exists' => 'الجهاز المختار غير موجود',

            'reason.required' => 'يرجى توضيح سبب طلب الجهاز',
            'reason.string' => 'سبب طلب الجهاز يجب أن يكون نصاً',
            'reason.max' => 'سبب طلب الجهاز يجب ألا يزيد عن 255 حرفاً',

            'used_before.required' => 'يرجى تحديد ما إذا كنت قد استخدمت هذا الجهاز من قبل',
            'used_before.boolean' => 'القيمة المحددة غير صالحة',

            'medical_report_file.file' => 'التقرير الطبي يجب أن يكون ملفاً صالحاً',
            'medical_report_file.mimes' => 'التقرير الطبي يجب أن يكون بصيغة PDF أو JPG أو JPEG أو PNG',
            'medical_report_file.max' => 'حجم التقرير الطبي يجب ألا يتجاوز 5 ميجابايت',

            'specialist_file.file' => 'تقرير الأخصائي يجب أن يكون ملفاً صالحاً',
            'specialist_file.mimes' => 'تقرير الأخصائي يجب أن يكون بصيغة PDF أو JPG أو JPEG أو PNG',
            'specialist_file.max' => 'حجم تقرير الأخصائي يجب ألا يتجاوز 5 ميجابايت',
        ];
    }
}
