<?php

namespace App;

use Illuminate\Database\Eloquent\Model;
use App\Faculty ;

class Department extends Model
{
    protected $guarded = [] ;
    public function faculty() {
        return $this->belongsTo(Faculty::class ,'faculty_id');
    }
}
