<?php

namespace Modules\Basicdata\Http\Controllers;

use App\Course;
use Illuminate\Contracts\Support\Renderable;
use Illuminate\Http\Request;
use Illuminate\Routing\Controller;
use App\CourseRequest;
class CourseController extends Controller
{
    /**
     * Display a listing of the resource.
     * @return Renderable
     */
    public function index()
    {
        $data = Course::all();
        return view('basicdata::courses.index', compact('data'));
    }

    /**
     * Show the form for creating a new resource.
     * @return Renderable
     */
    public function create()
    {
        return view('basicdata::courses.create');
    }

    /**
     * Store a newly created resource in storage.
     * @param Request $request
     * @return Renderable
     */
    public function store(Request $request)
    {
        $data = $request->validate([
            'name' => 'required|string|max:255',
            'description' => 'nullable|string',
            'target_audience' => 'required|string|max:255',
            'days' => 'required|array|min:1',
            'days.*' => 'required|in:sunday,monday,tuesday,wednesday,thursday',
            'duration' => 'required|string|max:255',
            'total_number_of_students' => 'required|integer|min:1',
            'date' => 'required|date',
            'is_active' => 'nullable|boolean',
        ]);

        $data['is_active'] = $request->has('is_active') ? 1 : 0;

        Course::create($data);

        return redirect()->route('courses.index')->with('success', 'Course created successfully.');
    }

    public function edit(Course $course)
    {
        return view('basicdata::courses.edit', compact('course'));
    }

    public function update(Request $request, Course $course)
    {
        $data = $request->validate([
            'name' => 'required|string|max:255',
            'description' => 'nullable|string',
            'target_audience' => 'required|string|max:255',
            'days' => 'required|array|min:1',
            'days.*' => 'required|in:sunday,monday,tuesday,wednesday,thursday',
            'duration' => 'required|string|max:255',
            'total_number_of_students' => 'required|integer|min:1',
            'date' => 'required|date',
            'is_active' => 'nullable|boolean',
        ]);

        $data['is_active'] = $request->has('is_active') ? 1 : 0;

        $course->update($data);

        return redirect()->route('courses.index')->with('success', 'Course updated successfully.');
    }

    public function delete(Course $course)
    {
        $course->delete();

        return redirect()->back()->with('success', 'Course deleted successfully.');
    }

    public function showRequests(Course $course)
    {
        $requests = CourseRequest::with(['student'])->where('course_id', $course->id)->get();
        return view('basicdata::courseRequests.index', compact('course', 'requests'));
    }
}
