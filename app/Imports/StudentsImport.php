<?php

namespace App\Imports;

use App\Student;
use Maatwebsite\Excel\Concerns\ToModel;
use Maatwebsite\Excel\Concerns\WithChunkReading;
use Maatwebsite\Excel\Concerns\WithHeadingRow;
use Maatwebsite\Excel\Concerns\WithValidation;
use Maatwebsite\Excel\Concerns\Importable;
use Maatwebsite\Excel\Events\ImportFailed;
use Maatwebsite\Excel\Concerns\WithEvents;
use Maatwebsite\Excel\Concerns\SkipsOnFailure;
use Maatwebsite\Excel\Concerns\SkipsFailures;
use Maatwebsite\Excel\Validators\Failure;
use Illuminate\Support\Facades\Hash;
class StudentsImport implements 
    ToModel,
    WithHeadingRow,
    WithChunkReading,
    WithValidation,
    WithEvents
{
    use SkipsFailures;

    public function model(array $row)
    {
        return new Student([
            'name' => $row['name'],
            'national_id' => $row['national_id'],
            'faculty_id' => $row['faculty_id'],
            'level' => $row['level'],
            'phone' => $row['phone'],
            'parent_phone' => $row['parent_phone'],
            'disability_type' => $row['disability_type'],
            'disability_description' => $row['disability_description'],
            'gender' => $row['gender'],
            'iq' => $row['iq'],
            'availability_services' => $row['availability_services'],
            'follows_in_center' => $row['follows_in_center'],
            'password'=>Hash::make($row['national_id']),
            'email'=>$row['email'],
        ]);
    }

    public function rules(): array
    {
        return [
            'name' => 'required|string|max:255',
            'birth_date'=>'nullable|date' ,
            'national_id' => [
                'required',
                'digits:14',
                'unique:students,national_id'
            ],
            'faculty_id' => 'required',
            'level' => 'required',
            'phone' => 'required|digits:11',
            'parent_phone' => 'nullable|digits:11',
            'disability_type' => 'nullable',
            'disability_description' => 'nullable|string|max:5000',
            'gender' => 'required|string',
            'iq' => 'nullable|numeric',
            'availability_services' => 'nullable',
            'follows_in_center' => 'nullable',
            'email' => 'nullable|email',
        ];
    }

    public function chunkSize(): int
    {
        return 500;
    }

    public function registerEvents(): array
    {
        return [
            ImportFailed::class => function (ImportFailed $event) {
                \Log::error($event->getException()->getMessage());
            },
        ];
    }

    public function onFailure(Failure ...$failures)
    {
        foreach ($failures as $failure) {
            \Log::error('Import Failed Row', [
                'row' => $failure->row(),
                'column' => $failure->attribute(),
                'errors' => $failure->errors(),
                'data' => $failure->values(),
            ]);
        }
    }
}