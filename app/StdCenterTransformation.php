<?php

namespace App;

use Illuminate\Database\Eloquent\Model;
use App\Student;
class StdCenterTransformation extends Model
{
    protected $guarded = [];



    public function visits()
    {
        return $this->hasMany(StdVisit::class, 'student_transformation_id');
    }



    public function student(){
        return $this->belongsTo(Student::class,'student_id') ;
    }

    public function latestVisit()
    {
        return $this->hasOne(StdVisit::class, 'student_transformation_id')->latest();
    }

    public function scopeFilter($query,$request) {
        return $query->when($request->organization , function($q) use ($request){
            $q->where('organization','like',"%{$request->organization}%");
        })
        ->when($request->faculty_id,function($q) use ($request) {
            $q->whereHas('student',function($q) use ($request){
                $q->where('faculty_id', $request->faculty_id);

            });
        });
    }
}
