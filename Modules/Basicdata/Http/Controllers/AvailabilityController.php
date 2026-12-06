<?php

namespace Modules\Basicdata\Http\Controllers;

use App\Availability;
use Illuminate\Contracts\Support\Renderable;
use Illuminate\Http\Request;
use Illuminate\Routing\Controller;

class AvailabilityController extends Controller
{
    /**
     * Display a listing of the resource.
     * @return Renderable
     */
    public function index()
    {
        $data = Availability::all();
        return view('basicdata::availability.index',compact('data'));
    }

    /**
     * Show the form for creating a new resource.
     * @return Renderable
     */
    public function create()
    {
        return view('basicdata::availability.create');
    }

    /**
     * Store a newly created resource in storage.
     * @param Request $request
     * @return Renderable
     */
    public function store(Request $request)
    {

        Availability::create(
            $request->validate([
                'name'=>'required|string|unique:availabilities' 
            ])
        ) ;

        return redirect()->back()->with('success','Availability Service Added Successfully') ;
    }

    /**
     * Remove the specified resource from storage.
     * @param int $id
     * @return Renderable
     */
    public function delete(Availability $availability)
    {
        $availability->delete();
        return redirect()->back()->with('success','Availability Service Deleted Successfully') ;

    }
}
