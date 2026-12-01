<?php

namespace Modules\Basicdata\Http\Controllers;
use Illuminate\Routing\Controller;
use Illuminate\Support\Facades\DB;
use Illuminate\Http\Request;
use App\StdCenterTransformation;
use App\StdHospitalTransformation;
use Modules\Basicdata\Http\Requests\StdCenterTransformationRequest;
use Modules\Basicdata\Http\Requests\StdCenterTransformationUpdate;
use App\Faculty;
use App\Student;

use  PDF;

class StdCenterTransformationController extends Controller
{

// Std Center Transformation
    //Index
    public function index(Request $request){
        $data = StdCenterTransformation::with('student')->filter($request)->get();
        $faculties = Faculty::all() ;
        return view('basicdata::stdCenterTransformation.index',compact('data','faculties'));
    }

    // store Std Center Transformation
    public function create(Student $student){
        return view('basicdata::stdCenterTransformation.create',compact('student'));
    }

    public function store(StdCenterTransformationRequest $request, Student $student){

        $data = $request->validated();
        
        try{
            $data['student_id'] = $student->id ;
            if ($request->hasFile('transformation_file')) {
                
                $file = $request->file('transformation_file');
                $path= file_upload($file , 'transformation_files');
                $data['transformation_file'] = $path ;
            }
            StdCenterTransformation::create($data) ;


        }catch(\Exception $e){
            return back()->with('error', 'حدث خطأ أثناء التسجيل: ' . $e->getMessage());
        }    

        return redirect()->route('student_center_transformation.index')->with('success','تم التسجيل بنجاح') ;

    }
    ////////////////////



    // edit Std Center Transformation
    public function edit($id){
        
        $data = StdCenterTransformation::with('student')->findOrFail($id);

        return view('basicdata::stdCenterTransformation.edit',compact('data'));
    }

    public function update(StdCenterTransformation $stdCenter , StdCenterTransformationUpdate $request){
    
        $data= $request->validated();
        try{
            if ($request->hasFile('transformation_file')) {    
                $file = $request->file('transformation_file');
                $path= file_upload($file , 'transformation_files');
                $data['transformation_file'] = $path ;
            }
            $stdCenter->update($data) ;
            
        }catch(\Exception $e){
            return back()->with('error', 'حدث خطأ أثناء التسجيل: ' . $e->getMessage());
        }    
        return redirect()->route('student_center_transformation.index')->with('success','تم التعديل بنجاح') ;
    }

    ////////////////////


    public function delete($id){
        try{
            $data =  StdCenterTransformation::findorfail($id);
            $data->delete();
        }catch(\Exception $e){
            return back()->with('error', 'حدث خطأ أثناء الحذف: ' . $e->getMessage());
        } 
        return redirect()->route('student_center_transformation.index')->with('success','تم الحذف بنجاح') ;

    }

    public function show($id){
        $data = StdCenterTransformation::with('student')->findOrFail($id);
        return view('basicdata::stdCenterTransformation.show',compact('data'));
    }

    public function pdf($id){
        $data = StdCenterTransformation::with('student')->findOrFail($id);
        $pdf = PDF::loadView('basicdata::pdf.stdCenter', compact('data'));
        return $pdf->download('student.pdf');
    }


    
}