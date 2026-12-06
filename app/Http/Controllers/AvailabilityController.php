<?php

namespace App\Http\Controllers;

use App\Availability;
use App\AvailabilityBatch;
use Illuminate\Http\Request;

class AvailabilityController extends Controller
{

    public function index() {
        $activeBatch = AvailabilityBatch::with('availabilities')->where('is_active',1)->latest()->first();
        $availabilities = Availability::all() ;
        return view('std-services.availability.index',compact('activeBatch','availabilities'));
    }

    public function store(Request $request){

    }
}
