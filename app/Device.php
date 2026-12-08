<?php

namespace App;

use Illuminate\Database\Eloquent\Model;

class Device extends Model
{
    protected $fillable = [
        'name',
        'available_quantity',
        'received_quantity',
        'maintenance_quantity',
        'remaining_quantity',
    ];

    public function requests()
    {
        return $this->hasMany(DeviceRequest::class);
    }
}
