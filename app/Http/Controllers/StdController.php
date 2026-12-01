<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Faculty ;
use App\Department ;
use App\Student ;
use App\Http\Requests\StdRegisterRequest;
use App\Services\StdService ;
 
class StdController extends Controller
{
    private $stdService ;
    public function __construct(StdService $stdService){
        $this->stdService = $stdService;
    }

    public function index(){
        $faculties = Faculty::all() ;
        return view('auth.register',compact('faculties')) ;
    }

    public function store(StdRegisterRequest $request)
    {
        $this->stdService->store(
            $request->validated(),
            $request
        );

        return redirect()
            ->back()
            ->with('success', 'تم تسجيل بيانات الطالب بنجاح');
    }

    public function getDepartments(Faculty $faculty)  {
        $departments = Department::where('faculty_id', $faculty->id)
        ->select('id', 'name_arabic')
        ->get();

        return response()->json($departments);
    }

    public function followRegisterStatus(){
        return view('track-register.index') ;
    }

    public function search(Request $request) {
        $request->validate([
            'national_id' => 'required|digits:14',
        ], [
            'national_id.required' => 'من فضلك أدخل الرقم القومي',
            'national_id.digits' => 'الرقم القومي يجب أن يتكون من 14 رقم',
        ]);

        $student = Student::with(['faculty', 'department'])
            ->where('national_id', $request->national_id)
            ->first();

        if (!$student) {
            return back()
                ->withInput()
                ->with('error', 'لم يتم العثور على طالب مسجل بهذا الرقم القومي');
        }
        return view('track-register.result',compact('student')) ;
    }
}
