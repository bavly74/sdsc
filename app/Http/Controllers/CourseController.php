<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use App\Course;
use App\CourseRequest;
class CourseController extends Controller
{
    public function index()
    {
        $courses = Course::with('registrations')->where('is_active', 1)->get();
        return view('std-services.courses.index', compact('courses'));
    }


    public function store(Request $request)
    {
        $data = $request->validate([
            'course_id' => 'required|exists:courses,id',
            'attended_before' => 'required|boolean',

            'attended_at_related_before' => 'required|boolean',

            'availability_needed' => 'required|string|max:255',

            'comments' => 'nullable|string|max:10000',
        ]);

        $result = DB::transaction(function () use ($data) {

            // Lock course to prevent simultaneous registrations
            $course = Course::where('id', $data['course_id'])
                ->where('is_active', 1)
                ->lockForUpdate()
                ->firstOrFail();

            // Count confirmed registrations only
            $registeredCount = CourseRequest::where(
                'course_id',
                $course->id
            )
            ->where('is_waiting_list', 0)
            ->count();

            // Determine whether student goes to waiting list
            $isWaitingList = $registeredCount >= $course->total_number_of_students;

            CourseRequest::create([
                'student_id' => auth('student')->id(),
                'course_id' => $course->id,

                'attended_before' => $data['attended_before'],

                'attended_at_related_before' =>
                    $data['attended_at_related_before'],

                'availability_needed' => $data['availability_needed'],

                'comments' => $data['comments'] ?? null,

                'is_waiting_list' => $isWaitingList,
            ]);

            return $isWaitingList;
        });

        if ($result) {
            return back()->with(
                'success',
                'تم تسجيل طلبك بنجاح، ولكن تم إضافتك إلى قائمة الانتظار لاكتمال العدد.'
            );
        }

        return back()->with(
            'success',
            'تم تسجيلك في الدورة بنجاح.'
        );
    }
}
