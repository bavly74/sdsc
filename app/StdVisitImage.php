<?php

namespace App;

use Illuminate\Database\Eloquent\Model;

class StdVisitImage extends Model
{
    protected $guarded = [];
    public function visit(){
        return $this->belongsTo(StdVisit::class,'visit_id');
    }
    public function student(){
        return $this->belongsTo(StdCenterTransformation::class,'student_transformation_id');
    }
}
