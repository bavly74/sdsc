<?php

namespace App;

use Illuminate\Database\Eloquent\Model;
use App\Device;
use App\Student;
class DeviceRequest extends Model
{
    protected $guarded = [];
    public function device()
    {
        return $this->belongsTo(Device::class);
    }
    public function student()
    {
        return $this->belongsTo(Student::class);
    }
}
