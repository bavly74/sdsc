<?php
namespace Modules\Basicdata\Http\Controllers;
use Illuminate\Routing\Controller;
use Illuminate\Support\Facades\DB;
use Illuminate\Http\Request;
use App\StdCenterTransformation;
use App\StdVisit;
use App\StdVisitImage;
use App\Faculty;
use Modules\Basicdata\Http\Requests\StdHospitalVisitsRequest;
use  PDF;
use Carbon\Carbon;
use Illuminate\Support\Str;
use Illuminate\Support\Facades\Storage;


class StdHospitalVisitsController extends Controller
{

   //show students files
   public function index(Request $request)
    {
        $type = $request->get('organization_type');

        $query = StdCenterTransformation::with('student');

        if ($type == 1) {
            $query->where('organization', 'مستشفي الطلاب');
        } elseif ($type == 2) {
            $query->where('organization', 'مركز الطب النفسي');
        }

        $data = $query->get();

        return view('basicdata::stdHospitalVisits.index', compact('data'));
    }
   ///////////


    //create a hospital visit
    public function create($id){
        $data = StdCenterTransformation::with('student')->findorfail($id);
        return view('basicdata::stdHospitalVisits.create',compact('data'));
    }

    public function store(StdCenterTransformation $student_transformation , StdHospitalVisitsRequest $request){

        $data = $request->validated();

        try{
            $data['next_visit_date'] = Carbon::parse($data['date'])->addDays($data['next_visit']) ;

            $visit = StdVisit::create([
                'student_transformation_id'=> $student_transformation->id,
                'clinic_name'=> $data['clinic_name'],
                'doctor_name'=> $data['doctor_name'],
                'date'=> $data['date'],
                'visit_type'=> $data['visit_type'],
                'medicines'=> $data['medicines']??null,
                'consultation'=> $data['consultation']??null,
                'status'=> $data['status']??null,
                'case_follow_up_procedures'=> $data['case_follow_up_procedures']??null,
                'tests_required_for_follow_up'=> $data['tests_required_for_follow_up']??null,
                'next_visit'=> $data['next_visit']??null,
                'next_visit_date'=> $data['next_visit_date']??null,
                'transformation_clinic_name'=> $data['transformation_clinic_name']??null 
            ]);
            $stdName = $student_transformation->student->name; 

            if(isset($data['rays'])){
                $this->storeVisitFiles($data['rays'], 'rays', 1, $stdName, $visit->id, $student_transformation->id);
            
            }

            if(isset($data['analysis'])){
                $this->storeVisitFiles($data['analysis'], 'analysis', 2, $stdName, $visit->id, $student_transformation->id);
            }

            if (isset($data['reports'])) {
                $this->storeVisitFiles($data['reports'], 'reports', 3, $stdName, $visit->id, $student_transformation->id);
            }

            if (isset($data['prescriptions'])) {
                $this->storeVisitFiles($data['prescriptions'], 'prescriptions', 4, $stdName, $visit->id, $student_transformation->id);
            }

            if(isset($data['other'])){
                $this->storeVisitFiles($data['other'], 'other', 5, $stdName, $visit->id, $student_transformation->id);
            }

        }
        catch(\Exception $e){
            return back()->with('error', 'حدث خطأ أثناء التسجيل: ' . $e->getMessage());
        }    
        return redirect()->route('visits.index')->with('success','تم التسجيل بنجاح') ;

    }

    private function storeVisitFiles(array $files, string $folder, int $type, $stdName, $visitId, $transformationId)
    {
        foreach ($files as $file) {
            $fileName = Str::random(10).'.'.$file->getClientOriginalExtension();
            $file->storeAs('public/uploads/hospital/'.$stdName.'/'.$folder, $fileName);

            StdVisitImage::create([
                'visit_id' => $visitId,
                'student_transformation_id' => $transformationId,
                'image' => 'uploads/hospital/'.$stdName.'/'.$folder.'/'.$fileName,
                'type' => $type,
            ]);
        }
    }

    ////////////////



    //show std visits
    public function show($id){
        
        $data = StdVisit::with('student','student','images')->where('student_transformation_id',$id)->get();
        $student = StdCenterTransformation::findOrFail($id);

         StdVisitImage::with('visit','student')->where('student_transformation_id',$id)->get();

        return  view('basicdata::stdHospitalVisits.show',compact('data','student'));
    }
    //////////


    //show std medical file
    public function showStdMedicalFile($id){
        $data = StdCenterTransformation::with('student','latestVisit')->findOrFail($id);
        return view('basicdata::stdHospitalVisits.show-std-file',compact('data'));
    }
    //////////

    //show all visits
    public function showAllVisits(){

        $today = Carbon::today();
        $sevenDaysFromToday = $today->copy()->addDays(7);
        $allVisits = StdVisit::with('student')->where('next_visit_date', '>=', $today)->get();
        $weeklyVisits = StdVisit::with('student')->where('next_visit_date', '>=', $today)->where('next_visit_date', '<=', $sevenDaysFromToday)->get();
        $upcomingVisits = StdVisit::with('student')->where('next_visit_date', '>=', $today)->where('next_visit_date', '>=', $sevenDaysFromToday)->get();

        return  view('basicdata::stdHospitalVisits.show-all-visits',compact('allVisits','weeklyVisits','upcomingVisits'));
    }
    //////////


    //edit a visit 
    public function edit($id){
        $data = StdVisit::with('student','images')->findorfail($id);
        return  view('basicdata::stdHospitalVisits.edit',compact('data'));
    }

    public function update(StdHospitalVisitsRequest $request , $id){
        $data = $request->validated();
        $visit = StdVisit::findOrFail($id);
        $data['next_visit_date'] = Carbon::parse($data['date'])->addDays($data['next_visit']) ;
        
        $visit->update([
                'clinic_name'=> $data['clinic_name'],
                'doctor_name'=> $data['doctor_name'],
                'date'=> $data['date'],
                'visit_type'=> $data['visit_type'],
                'medicines'=> $data['medicines']??null,
                'consultation'=> $data['consultation']??null,
                'status'=> $data['status']??null,
                'case_follow_up_procedures'=> $data['case_follow_up_procedures']??null,
                'tests_required_for_follow_up'=> $data['tests_required_for_follow_up']??null,
                'next_visit'=> $data['next_visit']??null,
                'next_visit_date'=> $data['next_visit_date']??null,
                'transformation_clinic_name'=> $data['transformation_clinic_name']??null 
            ]);
        
        $stdName = $request->name; 
        if(isset($data['rays'])){
            foreach($data['rays'] as $ray){
                $this->storeVisitFiles($data['rays'], 'rays', 1 , $stdName, $visit->id, $visit->student_transformation_id);

            }
        }

        if(isset($data['analysis'])){
            foreach($data['analysis'] as $analysis){
                $this->storeVisitFiles($data['analysis'], 'analysis', 2  , $stdName, $visit->id, $visit->student_transformation_id);
            }
        }

        if (isset($data['reports'])) {
                $this->storeVisitFiles($data['reports'], 'reports', 3, $stdName, $visit->id, $visit->student_transformation_id);
            }

        if (isset($data['prescriptions'])) {
                $this->storeVisitFiles($data['prescriptions'], 'prescriptions', 4, $stdName, $visit->id, $visit->student_transformation_id);
        }

        if(isset($data['other'])){
            foreach($data['other'] as $other){
                $this->storeVisitFiles($data['other'], 'other', 5  , $stdName, $visit->id, $visit->student_transformation_id);

            }
        }

        return redirect()->back()->with('success','تم التعديل بنجاح') ;
    }


    public function deleteImg(Request $request , $id){
      $image = StdVisitImage::findorFail($id);    
      Storage::delete('/public' .'/'. $image->image);
      $image->delete() ;
        return redirect()->back()->with('error', 'تم حذف الصورة بنجاح') ;
    }
    //////////

    
    public function pdf($id){
         $data = StdCenterTransformation::with('student','latestVisit')->findOrFail($id);
        $pdf = PDF::loadView('basicdata::pdf.stdHospital', compact('data'));
        return $pdf->download('student.pdf');
    }


    
}