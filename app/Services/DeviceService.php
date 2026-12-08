<?php

namespace App\Services;

use App\DeviceRequest;
use Illuminate\Http\Request;

class DeviceService
{
    public function store($student, array $data, Request $request)
    {
        $medicalReportPath = null;
        $specialistFilePath = null;

        if ($request->hasFile('medical_report_file')) {
            $medicalReportPath = file_upload(
                $request->file('medical_report_file'),
                'device_requests/medical_reports'
            );
        }

        if ($request->hasFile('specialist_file')) {
            $specialistFilePath = file_upload(
                $request->file('specialist_file'),
                'device_requests/specialist_files'
            );
        }

        return DeviceRequest::create([
            'device_id' => $data['device_id'],
            'student_id' => $student->id,
            'reason' => $data['reason'],
            'used_before' => (bool) $data['used_before'],
            'medical_report_file' => $medicalReportPath,
            'specialist_file' => $specialistFilePath,
        ]);
    }
}
