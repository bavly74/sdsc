<?php

namespace App;

use Illuminate\Database\Eloquent\Model;
use App\Availability ;
use App\AvailabilityBatchRequest ;

class AvailabilityBatch extends Model
{
    protected $guarded = [];

        // Many to Many with Availability
    public function availabilities()
    {
        return $this->belongsToMany(
            Availability::class,
            'availability_batch_pivot',
            'availability_batch_id',
            'availability_id'
        )->withPivot('id', 'is_active')
         ->withTimestamps();
    }

    // One to Many with AvailabilityBatchRequest
    public function requests()
    {
        return $this->hasMany(
            AvailabilityBatchRequest::class,
            'availability_batch_id'
        );
    }
}
