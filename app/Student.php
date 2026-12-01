<?php

namespace App;

use Illuminate\Database\Eloquent\Model;
use App\Faculty ;
use App\Department ;
use Illuminate\Foundation\Auth\User as Authenticatable;

class Student extends Authenticatable
{
    protected $guarded=[] ;
        protected $hidden = [
        'password',
        'remember_token',
    ];
    protected $casts = [
        'use_device' => 'array'
    ];

    public function faculty() {
        return $this->belongsTo(Faculty::class) ;
    }
    public function department() {
        return $this->belongsTo(Department::class) ;
    }

    public function scopeFilter($query, $request)
    {
        return $query
            ->when($request->national_id, function ($q, $nationalId) {
                $q->where('national_id', 'like', "%{$nationalId}%");
            })
            ->when($request->name, function ($q, $name) {
                $q->where('name', 'like', "%{$name}%");
            })
            ->when($request->faculty_id, function ($q, $facultyId) {
                $q->where('faculty_id', $facultyId);
            });
    }
}
