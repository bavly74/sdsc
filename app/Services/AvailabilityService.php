<?php

namespace App\Services ;
use App\Student;
use Illuminate\Support\Facades\Hash;
use App\AvailabilityBatch;
use App\AvailabilityBatchRequest;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\ValidationException;

class AvailabilityService
{
    const DAILY_LIMIT = 40;
    const HOURLY_LIMIT = 5;

    public function store($student, array $data)
    {
        return DB::transaction(function () use ($student, $data) {

            // Get active batch
            $batch = AvailabilityBatch::where('is_active', 1)
                ->latest()
                ->first();

            if (!$batch) {
                throw ValidationException::withMessages([
                    'availability_id' => 'لا توجد إتاحة متاحة حالياً.',
                ]);
            }

            // Lock the pivot row to prevent concurrent registrations
            $pivot = DB::table('availability_batch_pivot')
                ->where('availability_batch_id', $batch->id)
                ->where('availability_id', $data['availability_id'])
                ->where('is_active', 1)
                ->lockForUpdate()
                ->first();

            if (!$pivot) {
                throw ValidationException::withMessages([
                    'availability_id' => 'الإتاحة المختارة غير متاحة في الوقت الحالي.',
                ]);
            }

            // Check total daily capacity (40)
            $dailyCount = AvailabilityBatchRequest::where(
                'availability_batch_id', $batch->id
            )
                ->where('availability_id', $data['availability_id'])
                ->where('day', $data['day'])
                ->count();

            if ($dailyCount >= self::DAILY_LIMIT) {
                throw ValidationException::withMessages([
                    'day' => 'اكتمل العدد المسموح لهذه الإتاحة في هذا اليوم (40 طالباً).',
                ]);
            }

            // Check hourly capacity (5)
            $hourlyCount = AvailabilityBatchRequest::where(
                'availability_batch_id', $batch->id
            )
                ->where('availability_id', $data['availability_id'])
                ->where('day', $data['day'])
                ->where('time', $data['time'])
                ->count();

            if ($hourlyCount >= self::HOURLY_LIMIT) {
                throw ValidationException::withMessages([
                    'time' => 'اكتمل العدد المسموح لهذه الساعة (5 طلاب).',
                ]);
            }

            $hadBefore = (bool) $data['had_availability_before'];

            return AvailabilityBatchRequest::create([
                'student_id' => $student->id,
                'availability_batch_id' => $batch->id,
                'availability_id' => $data['availability_id'],
                'day' => $data['day'],
                'time' => $data['time'],

                'had_availability_before' => $hadBefore,

                'prev_availability_id' => $hadBefore
                    ? ($data['prev_availability_id'] ?? null)
                    : null,

                'prev_day' => $hadBefore
                    ? ($data['prev_day'] ?? null)
                    : null,

                'organization' => $hadBefore
                    ? ($data['organization'] ?? null)
                    : null,

                'was_useful' => $hadBefore
                    ? ($data['was_useful'] ?? null)
                    : null,

                'comments' => $hadBefore
                    ? ($data['comments'] ?? null)
                    : null,
            ]);
        });
    }
}
