<?php

namespace Modules\Basicdata\Http\Controllers;

use Illuminate\Contracts\Support\Renderable;
use Illuminate\Http\Request;
use Illuminate\Routing\Controller;
use App\AvailabilityBatchRequest;

class AvailabilityBatchRequestsController extends Controller
{
    /**
     * Display a listing of the resource.
     * @return Renderable
     */
    public function index(Request $request, $batch)
    {
        $data = AvailabilityBatchRequest::where('availability_batch_id', $batch)->get();
        return view('basicdata::availabilityBatchRequests.index', compact('data'));
    }

    public function updateStatus(Request $request, $id)
    {
        $request->validate([
            'request_status' => 'required|in:new,under_review,missing_documents,interviewed,approved,rejected,needs_document_completion',
        ]);

        $availabilityRequest = AvailabilityBatchRequest::findOrFail($id);

        $availabilityRequest->update([
            'request_status' => $request->request_status,
        ]);

        return back()->with('success', 'تم تحديث حالة الطلب بنجاح');
    }

    /**
     * Show the form for creating a new resource.
     * @return Renderable
     */
    public function create()
    {
        return view('basicdata::create');
    }

    /**
     * Store a newly created resource in storage.
     * @param Request $request
     * @return Renderable
     */
    public function store(Request $request)
    {
        //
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
     * @param int $id
     * @return Renderable
     */
    public function edit($id)
    {
        return view('basicdata::edit');
    }

    /**
     * Update the specified resource in storage.
     * @param Request $request
     * @param int $id
     * @return Renderable
     */
    public function update(Request $request, $id)
    {
        //
    }

    /**
     * Remove the specified resource from storage.
     * @param int $id
     * @return Renderable
     */
    public function destroy($id)
    {
        //
    }
}
