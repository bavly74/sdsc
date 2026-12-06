<?php

namespace App;

use Illuminate\Database\Eloquent\Model;
use App\Course;
use App\Student;
class CourseRequest extends Model
{
    protected $fillable = [
        'student_id',
        'course_id',
        'attended_before',
        'attended_at_related_before',
        'is_waiting_list',
        'availability_needed',
        'comments',
    ];

    protected $casts = [
        'attended_before' => 'boolean',
        'attended_at_related_before' => 'boolean',
        'is_waiting_list' => 'boolean',
    ];

    public function course()
    {
        return $this->belongsTo(Course::class);
    }

    public function student()
    {
        return $this->belongsTo(Student::class);
    }
}
