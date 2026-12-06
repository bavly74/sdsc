<?php

namespace Modules\Basicdata\Http\Controllers;

use App\Availability;
use App\AvailabilityBatch;
use Illuminate\Contracts\Support\Renderable;
use Illuminate\Http\Request;
use Illuminate\Routing\Controller;

class AvailabilityBatchController extends Controller
{
    /**
     * Display a listing of the resource.
     * @return Renderable
     */
    public function index()
    {
        $data = AvailabilityBatch::all() ;
        return view('basicdata::availabilityBatch.index',compact('data'));
    }

    /**
     * Show the form for creating a new resource.
     * @return Renderable
     */
    public function create()
    {
        $availabilities = Availability::all() ;
        return view('basicdata::availabilityBatch.create',compact('availabilities'));
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'title' => 'required|string|max:255',
            'is_active' => 'required|boolean',
            'availabilities' => 'required|array|min:1',
            'availabilities.*' => 'required|exists:availabilities,id',
        ]);

        $batch = AvailabilityBatch::create([
            'title' => $data['title'],
            'is_active' => $data['is_active'],
        ]);

        $batch->availabilities()->attach($data['availabilities']);

        return redirect()
            ->route('availabilityBatches.index')
            ->with('success', 'Availability Batch created successfully');
    }


    /**
     * Show the form for editing the specified resource.
     * @param int $id
     * @return Renderable
     */
    public function edit(AvailabilityBatch $batch)
    {
        $batch->load('availabilities');
        $availabilities = Availability::all() ;
        return view('basicdata::availabilityBatch.edit',compact('availabilities','batch'));
    }


    
    public function update(Request $request, AvailabilityBatch $batch)
    {
        $data = $request->validate([
            'title' => 'required|string|max:255',
            'is_active' => 'required|boolean',
            'availabilities' => 'required|array|min:1',
            'availabilities.*' => 'required|exists:availabilities,id',
        ]);

        $batch->update([
            'title' => $data['title'],
            'is_active' => $data['is_active'],
        ]);

        $batch->availabilities()->sync($data['availabilities']);

        return redirect()
            ->route('availabilityBatches.index')
            ->with('success', 'Availability Batch updated successfully');
    }
    /**
     * Remove the specified resource from storage.
     * @param int $id
     * @return Renderable
     */
    public function delete(AvailabilityBatch $batch)
    {
        $batch->delete() ;
        return redirect()->back()->with('success','Availability Batch Deleted Successfully') ;
    }
}
