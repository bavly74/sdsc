<?php

namespace App\Services ;
use App\Student;
use Illuminate\Support\Facades\Hash;

class StdService{

    public function store($data, $request)
    {
        $data['password'] = Hash::make($data['national_id']) ;

        $data['disability_type'] = implode(',',$data['disability_type']) ;

        unset($data['declaration']);

        $student = Student::create($data);

        $this->uploadStdFiles($request, $student);

        $student->save();

        return $student;
    }

    private function uploadStdFiles($request,$student){
        $files = [
            'national_id_image' => 'students/national_ids',
            'service_image' => 'students/service_images',
            'medical_report_image' => 'students/medical_report_images',
            'psychological_report_image' => 'students/psychological_report_images',
            'iq_test_image' => 'students/iq_test_images',
        ];

        foreach ($files as $field => $folder) {
            if ($request->hasFile($field)) {
                $student->$field = file_upload(
                    $request->file($field),
                    $folder
                );
            }
        }
    }
}