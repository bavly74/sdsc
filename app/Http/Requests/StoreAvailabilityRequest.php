<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class StoreAvailabilityRequest extends FormRequest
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
            'availability_id' => [
                'required',
                'integer',
                'exists:availabilities,id',
            ],

            'day' => [
                'required',
                'in:Sunday,Monday,Tuesday,Wednesday,Thursday',
            ],

            'time' => [
                'required',
                'in:9am,10am,11am,12pm,1pm,2pm,3pm,4pm',
            ],

            'had_availability_before' => [
                'required',
                'boolean',
            ],

            'prev_availability_id' => [
                'required_if:had_availability_before,1',
                'nullable',
                'integer',
                'exists:availabilities,id',
            ],

            'prev_day' => [
                'required_if:had_availability_before,1',
                'nullable',
                'in:خلال الفصل الدراسى الحالى,خلال العام الجامعى الحالى,خلال العام الجامعى السابق,منذ اكثر من عام,اخري',
            ],

            'organization' => [
                'required_if:had_availability_before,1',
                'nullable',
                'string',
                'max:255',
            ],

            'was_useful' => [
                'required_if:had_availability_before,1',
                'nullable',
                'boolean',
            ],

            'comments' => [
                'nullable',
                'string',
                'max:5000',
            ],
        ];
    }

    public function messages()
    {
        return [
            'availability_id.required' => 'يرجى اختيار نوع التوافر',
            'availability_id.integer' => 'نوع التوافر غير صالح',
            'availability_id.exists' => 'نوع التوافر غير موجود',

            'day.required' => 'يرجى اختيار اليوم',
            'day.in' => 'اليوم المختار غير صالح',

            'time.required' => 'يرجى اختيار الوقت',
            'time.in' => 'الوقت المختار غير صالح',

            'had_availability_before.required' => 'يرجى تحديد ما إذا كنت قد حصلت على توافر من قبل',
            'had_availability_before.boolean' => 'القيمة المحددة غير صالحة',

            'prev_availability_id.required_if' => 'يرجى اختيار نوع التوافر السابق',
            'prev_availability_id.integer' => 'نوع التوافر السابق غير صالح',
            'prev_availability_id.exists' => 'نوع التوافر السابق غير موجود',

            'prev_day.required_if' => 'يرجى اختيار اليوم السابق',
            'prev_day.in' => 'اليوم السابق المختار غير صالح',

            'organization.required_if' => 'يرجى إدخال اسم المؤسسة السابقة',
            'organization.string' => 'اسم المؤسسة السابقة يجب أن يكون نصًا',
            'organization.max' => 'اسم المؤسسة السابقة يجب ألا يزيد عن 255 حرفًا',

            'was_useful.required_if' => 'يرجى تحديد ما إذا كان التوافر السابق مفيدًا',
            'was_useful.boolean' => 'القيمة المحددة غير صالحة',

            'comments.string' => 'التعليقات يجب أن تكون نصًا',
            'comments.max' => 'التعليقات يجب ألا تزيد عن 5000 حرفًا',
        ];
    }
}
