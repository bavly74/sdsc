<?php

namespace App;

use Illuminate\Database\Eloquent\Model;

class StdVisit extends Model
{
    protected $guarded=[];

    
    public function student(){
        return $this->belongsTo(StdCenterTransformation::class,'student_transformation_id');   
    }


    public function images()
    {
        return $this->hasMany(StdVisitImage::class, 'visit_id');
    }


}
