<?php

namespace App\Http\Controllers;

use App\Device;
use App\Http\Requests\StoreDeviceRequest;
use App\Services\DeviceService;
use Illuminate\Support\Facades\Auth;

class DeviceController extends Controller
{
    private $deviceService;

    public function __construct(DeviceService $deviceService)
    {
        $this->deviceService = $deviceService;
    }

    public function index()
    {
        $devices = Device::all();
        return view('std-services.devices.index', compact('devices'));
    }

    public function store(StoreDeviceRequest $request)
    {
        $student = Auth::guard('student')->user();

        $this->deviceService->store($student, $request->validated(), $request);

        return redirect()->back()->with('success', 'تم تسجيل طلب الجهاز بنجاح.');
    }
}
