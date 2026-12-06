<?php

namespace App;

use App\AvailabilityBatch ;
use App\AvailabilityBatchRequest ;

use Illuminate\Database\Eloquent\Model;

class Availability extends Model
{
    protected $guarded=[] ;

     public function batches()
    {
        return $this->belongsToMany(
            AvailabilityBatch::class,
            'availability_batch_pivot',
            'availability_id',
            'availability_batch_id'
        )->withPivot('id', 'is_active')
         ->withTimestamps();
    }

    // Current availability requests
    public function requests()
    {
        return $this->hasMany(
            AvailabilityBatchRequest::class,
            'availability_id'
        );
    }

    // Previous availability requests
    public function previousRequests()
    {
        return $this->hasMany(
            AvailabilityBatchRequest::class,
            'prev_availability_id'
        );
    }
}
