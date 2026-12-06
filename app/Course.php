<?php

namespace App;

use Illuminate\Database\Eloquent\Model;
use App\CourseRequest;
class Course extends Model
{
    protected $fillable = [
        'name',
        'description',
        'target_audience',
        'days',
        'duration',
        'total_number_of_students',
        'date',
        'is_active',
    ];

    protected $casts = [
        'days' => 'array',
        'date'  => 'date',
        'is_active' => 'boolean',
    ];

    public function registrations()
    {
        return $this->hasMany(CourseRequest::class);
    }
}
