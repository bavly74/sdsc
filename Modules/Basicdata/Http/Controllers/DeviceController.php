<?php

namespace Modules\Basicdata\Http\Controllers;

use Illuminate\Contracts\Support\Renderable;
use Illuminate\Http\Request;
use Illuminate\Routing\Controller;
use App\Device;
use App\DeviceRequest;

class DeviceController extends Controller
{
    /**
     * Display a listing of the resource.
     * @return Renderable
     */
    public function index()
    {
        $data = Device::all();
        return view('basicdata::devices.index', compact('data'));
    }

    /**
     * Show the form for creating a new resource.
     * @return Renderable
     */
    public function create()
    {
        return view('basicdata::devices.create');
    }

    /**
     * Store a newly created resource in storage.
     * @param Request $request
     * @return Renderable
     */
    public function store(Request $request)
    {
        

        Device::create($request->validate([
            'name' => 'required|string|max:255',
            'available_quantity' => 'required|integer|min:1',
            'received_quantity' => 'required|integer|min:1',
            'maintenance_quantity' => 'required|integer|min:1',
            'remaining_quantity' => 'required|integer|min:1',
        ]));

        return redirect()->route('devices.index')->with('success', 'Device created successfully.');
    }

    public function showRequests(Device $device)
    {
        $requests = DeviceRequest::with(['student'])
            ->where('device_id', $device->id)
            ->latest()
            ->get();

        return view('basicdata::deviceRequests.index', compact('device', 'requests'));
    }

    /**
     * Show the specified resource.
     * @param int $id
     * @return Renderable
     */
    public function show($id)
    {
        return view('basicdata::show');
    }

    /**
     * Show the form for editing the specified resource.
     * @param Device $device
     * @return Renderable
     */
    public function edit(Device $device)
    {
        return view('basicdata::devices.edit', compact('device'));
    }

    /**
     * Update the specified resource in storage.
     * @param Request $request
     * @param Device $device
     * @return \Illuminate\Http\RedirectResponse
     */
    public function update(Request $request, Device $device)
    {
        $data = $request->validate([
            'name' => 'required|string|max:255',
            'available_quantity' => 'required|integer|min:0',
            'received_quantity' => 'required|integer|min:0',
            'maintenance_quantity' => 'required|integer|min:0',
            'remaining_quantity' => 'required|integer|min:0',
        ]);

        $device->update($data);

        return redirect()->route('devices.index')->with('success', 'Device updated successfully.');
    }

    /**
     * Remove the specified resource from storage.
     * @param Device $device
     * @return \Illuminate\Http\RedirectResponse
     */
    public function delete(Device $device)
    {
        $device->delete();

        return redirect()->back()->with('success', 'Device deleted successfully.');
    }
}
