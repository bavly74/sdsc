<?php

namespace App\Http\Controllers;

use App\Availability;
use App\AvailabilityBatch;
use Illuminate\Support\Facades\Auth;
use App\Services\AvailabilityService;
use App\Http\Requests\StoreAvailabilityRequest;
class AvailabilityController extends Controller
{
    private $availabilityService;
    public function __construct(AvailabilityService $availabilityService)
    {
        $this->availabilityService = $availabilityService;
        $this->middleware('auth');
    }
    public function index() {
        $activeBatch = AvailabilityBatch::with('availabilities')->where('is_active',1)->latest()->first();
        $availabilities = Availability::all() ;
        return view('std-services.availability.index',compact('activeBatch','availabilities'));
    }

    public function store(StoreAvailabilityRequest $request){
        $student = Auth::guard('student')->user();
        $this->availabilityService->store($student, $request->validated());
        return redirect()->back()->with('success', 'تم تسجيل الطلب بنجاح.');
    }
}
