<?php

namespace Modules\Basicdata\Http\Controllers;

use Illuminate\Contracts\Support\Renderable;
use Illuminate\Http\Request;
use Illuminate\Routing\Controller;
use App\Student;
use App\Faculty;
use Modules\Basicdata\Http\Requests\StudentStore;
use Modules\Basicdata\Http\Requests\StudentUpdate;
use App\Imports\StudentsImport;
use Maatwebsite\Excel\Facades\Excel;
use Maatwebsite\Excel\Validators\ValidationException;
use Illuminate\Support\Facades\Hash;
use App\Services\StdService ;
class StudentController extends Controller
{
    private $stdService ;
    public function __construct(StdService $stdService){
        $this->stdService = $stdService ;
    }
    /**
     * Display a listing of the resource.
     * @return Renderable
     */
    public function index(Request $request)
    {
        $data=Student::filter($request)->get() ;
        $faculties=Faculty::all() ;
        return view('basicdata::students.index',compact('data','faculties'));
    }

    /**
     * Show the form for creating a new resource.
     * @return Renderable
     */
    public function create()
    {
        $faculties=Faculty::all() ;
        return view('basicdata::students.create',compact('faculties'));
    }

    /**
     * Store a newly created resource in storage.
     * @param Request $request
     * @return Renderable
     */
    public function store(StudentStore $request)
    {
        $data=$request->validated() ;
        $this->stdService->store(
            $data ,
            $request
        );
        return redirect()->route('students.index')->with('success','student added successfully') ;
    }



    /**
     * Show the form for editing the specified resource.
     * @param int $id
     * @return Renderable
     */
    public function edit(Student $student)
    {
        $faculties=Faculty::all() ;
        return view('basicdata::students.edit',compact('student','faculties'));
    }

    /**
     * Update the specified resource in storage.
     * @param Request $request
     * @param int $id
     * @return Renderable
     */
    public function update(StudentUpdate $request, Student $student)
    {
        $data=$request->validated() ;
        if(isset($data['disability_type'])){
            $data['disability_type']=implode(',', $data['disability_type']) ;
        } 
        $student->update($data) ;
        return redirect()->route('students.index')->with('success','student updated successfully') ;
    }

    public function show(Student $student) {
        return view('basicdata::students.show',compact('student'));
    }

    
    public function toggle(Request $request,Student $student) {
        $request->validate([
            'is_approved' => 'required|in:1,2',
        ]);

        $student->update([
            'is_approved' => $request->is_approved,
        ]);

        return back()->with('success', 'تم تحديث قرار الطالب بنجاح');
    }

    /**
     * Remove the specified resource from storage.
     * @param int $id
     * @return Renderable
     */
    public function destroy(Student $student)
    {
        $student->delete() ;
        return redirect()->route('students.index')->with('success','student deleted successfully') ;
    }

    public function importExcel () {
        return view('basicdata::students.importExcel') ;
    }

    public function import(Request $request) {

            $request->validate([
                'file' => 'required|mimes:xlsx,xls',
            ]);

            try {

                Excel::import(new StudentsImport, $request->file('file'));

                return redirect()->route('students.index')->with('success', 'Import completed successfully');

            } catch (ValidationException $e) {

                $errors = [];

                foreach ($e->failures() as $failure) {
                    $row = $failure->row() - 1;

                    $errors[] = "Row {$row} - {$failure->attribute()}: " .
                                implode(', ', $failure->errors());
                }

                return back()->withErrors($errors);
            }
    }

}
