<?php

namespace App;
use App\Student;
use App\AvailabilityBatch;
use App\Availability;
use Illuminate\Database\Eloquent\Model;

class AvailabilityBatchRequest extends Model
{
    protected $guarded = [];
    
    public function student()
    {
        return $this->belongsTo(Student::class, 'student_id');
    }

    public function batch()
    {
        return $this->belongsTo(
            AvailabilityBatch::class,
            'availability_batch_id'
        );
    }

    // Current availability
    public function availability()
    {
        return $this->belongsTo(
            Availability::class,
            'availability_id'
        );
    }

    // Previous availability
    public function previousAvailability()
    {
        return $this->belongsTo(
            Availability::class,
            'prev_availability_id'
        );
    }
}
