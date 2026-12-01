@extends('basicdata::layouts.master')
@section('title' , 'Add Student Transformation')
@section('content')
<div class="wrap-content container" id="container">
     <!-- start: PAGE TITLE -->
     <section id="page-title" class="padding-top-15 padding-bottom-15" style="padding-bottom: 0px !important;">
        <div class="row">
            <div class="col-sm-8">
                <h1 class="mainTitle" style="font-weight: 700;">تعديل زيارة</h1>
                <br>
                <ul class="breadcrumbs">
                    <li>
                        <a id="first" href="#">
                            <span>You Are Here</span>
                        </a>
                    </li>
                    <li>
                        @if(request()->type == 'main')
                        @php $url = route('dashboard') @endphp
                        @elseif(request()->type == 'std')
                        @php $url = route('dashboard.studentsaffairs') @endphp
                        @elseif(request()->type == 'pstd')
                        @php $url = route('dashboard.postgraduate') @endphp
                        @else
                        @php $url = route('dashboard.community') @endphp
                        @endif
                        <a href="{{ $url }}">
                            <span>Dashboard</span>
                        </a>
                    </li>
                    <li>
                        <a href={{ route('student_center_transformation.index' , ['type' => request()->type]) }}>
                            <span>نظام الرعاية الصحية</span>
                        </a>
                    </li>
                    <li>
                        <a href="#">
                            <span>تعديل زيارة</span>
                        </a>
                    </li>
                </ul>
            </div>
            <ol class="breadcrumb" style="margin: 0 !important;">
                <li>
                    <span>Dashboard</span>
                </li>
                <li class="active">
                    <span>إضافة زيارة</span>
                </li>
            </ol>
        </div>
    </section>
    @if ($errors->any())
        <div class="alert alert-danger">
            <ul>
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif
    <div class="container-fluid container-fullw">
        <div class="row">
            <div class="col-md-12">
                <div class="box-register" style="direction: rtl;">
                    <form action="{{ route('visits.update' ,['type' => request()->type , 'id'=>$data->id]) }}" method="POST" enctype="multipart/form-data" >
                            @csrf
                            <fieldset class="p-4 mx-auto w-full">
                                <legend>
                                    بيانات الطالب
                                </legend>

                                <div class="table-responsive">
                                    <table class="table table-bordered">
                                        <tbody>
                                            <tr>
                                                <th class="w-25">الاسم</th>
                                                <td>{{ $data->student->student->name }}</td>
                                            </tr>
                                            <tr>
                                                <th>الرقم القومي</th>
                                                <td>{{ $data->student->student->national_id }}</td>
                                            </tr>
                                            <tr>
                                                <th>الكلية</th>
                                                <td>{{ $data->student->student->faculty->name_ar }}</td>
                                            </tr>
                                            <tr>
                                                <th>الفرقة</th>
                                                <td>{{ $data->student->student->level }}</td>
                                            </tr>
                                            <tr>
                                                <th>الهاتف</th>
                                                <td>{{ $data->student->student->phone }}</td>
                                            </tr>
                                            <tr>
                                                <th>هاتف ولي الأمر</th>
                                                <td>{{ $data->student->student->parent_phone ?? '-' }}</td>
                                            </tr>
                                            <tr>
                                                <th>نوع الإعاقة</th>
                                                <td>{{ $data->student->student->disability_type ?? '-' }}</td>
                                            </tr>
                                            <tr>
                                                <th>وصف الإعاقة</th>
                                                <td>{{ $data->student->student->disability_description ?? '-' }}</td>
                                            </tr>
                                            <tr>
                                                <th>النوع</th>
                                                <td>{{ $data->student->student->gender == 1 ? 'ذكر' : 'أنثى' }}</td>
                                            </tr>
                                            <tr>
                                                <th>IQ</th>
                                                <td>{{ $data->student->student->iq ?? '-' }}</td>
                                            </tr>
                                            <tr>
                                                <th>الخدمات المتاحة</th>
                                                <td>{{ $data->student->student->availability_services ?? '-' }}</td>
                                            </tr>
                                            <tr>
                                                <th>يتابع في المركز</th>
                                                <td>{{ $data->student->student->follows_in_center == 1 ? 'نعم' : 'لا' }}</td>
                                            </tr>
                                            <tr>
                                                <th>مجموع الثانوية العامة</th>
                                                <td>{{ $data->student->student->high_school_degree ?? '-' }}</td>
                                            </tr>
                                            <tr>
                                                <th>المطلوب عمله من الجهة</th>
                                                <td>{{ $data->student->organization_action ?? '-' }}</td>
                                            </tr>
                                            <tr>
                                                <th>جواب التحويل</th>
                                                <td><a href="{{asset('storage/'.$data->student->transformation_file)}}">View File </a></td>
                                            </tr>
                                        </tbody>
                                    </table>
                                </div>

                            </fieldset><br>
                            <fieldset class="p-4 mx-auto w-full">
                                <legend>
                                   معلومات الزيارة
                                </legend>
                                <div class="row">
                                    
                                            <div class="form-group col-md-4" >
                                                 <label for="date">التاريخ <span style="color:red">*</span></label>
                                                <input type="date" class="form-control" name="date" value="{{ $data->date }}" required>
                                                <x-has-error error="date" />
                                            </div>

                                            <div class="form-group col-md-4" >
                                         <label for="clinic_name">اسم العيادة <span style="color:red">*</span></label>
                                        <select  class="form-control" name="clinic_name"  required>
                                            <option value="{{$data->clinic_name}}">{{$data->clinic_name}}</option>

                                            <option value="باطنه عامه">باطنه عامه</option>
                                            <option value="باطنه قلب">باطنه قلب</option>
                                            <option value="غدد و سكر">غدد و سكر</option>
                                            <option value="حساسيه و مناعه">حساسيه و مناعه</option>
                                            <option value="باطنه جهاز هضمي ">باطنه جهاز هضمي </option>
                                            <option value="باطنه كلى">باطنه كلى</option>
                                            <option value="باطنه مخ و أعصاب">باطنه مخ و أعصاب</option>
                                            <option value="اورام">اورام</option>
                                            <option value="نفسيه">نفسيه</option>
											<option value="عيادة النسا">عيادة النسا</option>
                                            <option value="جراحه عامه">جراحه عامه</option>
                                            <option value="جراحه مسالك">جراحه مسالك</option>
                                            <option value="جراحه مخ و اعصاب">جراحه مخ و اعصاب</option>
                                            <option value="جراحه عظام">جراحه عظام</option>
                                            <option value="إصابات ملاعب">إصابات ملاعب</option>
                                            <option value="عيادة الرمد">عيادة الرمد</option>
                                            <option value="أنف و أذن">أنف و أذن</option>
                                            <option value="تخاطب">تخاطب</option>
											<option value="جلديه">جلديه</option>
											<option value="علاج طبيعي">علاج طبيعي</option>
											<option value="عيادة الأسنان">عيادة الأسنان</option>

                                        </select>
                                        <x-has-error error="clinic_name" />
                                    </div>

                                    
                                            
                                </div>

                                <div class="row">
                                    
                                    

                                    <div class="form-group col-md-4" >
                                         <label for="doctor_name">اسم الدكتور</label>
                                        <input type="text" class="form-control" name="doctor_name" value="{{$data->doctor_name }}" required>
                                        <x-has-error error="doctor_name" />
                                    </div>

                                    <div class="form-group col-md-4" >
                                         <label for="visit_type">نوع الزيارة</label>
                                        <select id="visit_type" class="form-control" name="visit_type" required>
                                            <option value="">اختر..</option>
                                            <option {{$data->visit_type==1?'selected':''}} value="1">اضافة تشخيص</option>
                                            <option  {{$data->visit_type==2?'selected':''}} value="2">عمل تحويل</option>
                                        </select>
                                        <x-has-error error="visit_type" />
                                    </div>


                                   
                             </div>


                            </fieldset><br>
                        
                            <div id="consultation" style="display:none;" >


                                <fieldset class="p-4 mx-auto w-full">
                                    <legend>
                                        التشخيص 
                                    </legend>


                                    
                                    <div class="row">
                                            <div class="form-group" style="margin-right: 21px;">
                                                <label for="consultation">التشخيص <span style="color:red"></span></label>
                                                <textarea class="form-control " cols="10" rows="6" name="consultation" required="required">{{$data->consultation??'' }}</textarea>
                                                <x-has-error error="consultation" />
                                            </div>

                                            <div class="form-group" style="margin-right: 21px;">
                                                <label for="medicines">الادوية الموصوفة <span style="color:red">*</span></label>
                                                <textarea class="form-control " cols="10" rows="6" name="medicines" required="required">{{$data->medicines??'' }}</textarea>
                                                <x-has-error error="medicines" />
                                            </div>

                                            <div class="form-group" style="margin-right: 21px;">
                                                <label for="status">الحالة <span style="color:red">*</span></label>
                                                <select class="form-control" name="status" required>
                                                    <option value="{{$data->status}}">{{$data->status}}</option>

                                                    <option value="مستقرة">مستقرة</option>
                                                    <option value="قابلة للتدهور">قابلة للتدهور</option>
                                                    <option value="قابلة للتحسن">قابلة للتحسن</option>
                                                </select>

                                                <x-has-error error="status" />
                                            </div>


                                    </div>

            
                                </fieldset><br>

                                <fieldset class="p-4 mx-auto w-full">
                                    <legend>
                                    التوصيات الطبية 
                                    </legend>
                                

                                    <div class="row">

                                            <div class="form-group" style="margin-right: 21px;">
                                                <label for="case_follow_up_procedures">إجراءات متابعة الحالة <span style="color:red">*</span></label>
                                                <textarea class="form-control " cols="10" rows="6" name="case_follow_up_procedures" required="required">{{$data->case_follow_up_procedures??''}}</textarea>
                                                <x-has-error error="case_follow_up_procedures" />
                                            </div>

                                            
                                            <div class="form-group" style="margin-right: 21px;">
                                                <label for="tests_required_for_follow_up">الفحوصات المطلوبة للمتابعة <span style="color:red">*</span></label>
                                                <textarea class="form-control " cols="10" rows="6" name="tests_required_for_follow_up" required="required">{{$data->tests_required_for_follow_up??''}}</textarea>
                                                <x-has-error error="tests_required_for_follow_up" />
                                            </div>

                                        <div class="form-group" style="margin-right: 21px;">
                                            <label for="next_visit">الزيارة القادمة في حالة الاحتياج اليها <span style="color:red">*</span></label>
                                            <select class="form-control" name="next_visit" required>
                                                
                                                <option {{$data->next_visit==10?'selected' : ''}} value="10">10 ايام</option>
                                                <option {{$data->next_visit==20?'selected' : ''}} value="20">20 يوم</option>
                                                <option {{$data->next_visit==30?'selected' : ''}} value="30">شهر</option>
                                                <option {{$data->next_visit==90?'selected' : ''}} value="90">3 اشهر</option>
                                                <option {{$data->next_visit==180?'selected' : ''}} value="180">6 اشهر</option>
                                                <option {{$data->next_visit==365?'selected' : ''}} value="365">12 شهر</option>
                                                <option value="365">عند الحاجة</option>

                                            </select>

                                            <x-has-error error="next_visit" />
                                        </div>

                                    </div>



                                </fieldset><br>

                                <fieldset class="p-4 mx-auto w-full">
                                    <legend>
                                    الملفات 
                                    </legend>
                                    <p style="color:red">حجم الصورة الواحدة لا يتعدي 2048 كيلو بايت *</p> 
                                    <p style="color:red">اجمالي عدد الصور التي يمكن رفعها 5 صور *</p> 
                                    <div class="row">

                                                <div class="form-group" style="margin-right: 21px;">
                                                    <label for="reports">تقرير الحالة <span style="color:red">*</span></label>
                                                    <input type="file"  class="dropify"  name="reports[]" accept="image/*" multiple></input>
                                                    <x-has-error error="reports" />
                                                </div>

                                                <div class="form-group" style="margin-right: 21px;">
                                                    <label for="prescriptions">الروشتة <span style="color:red">*</span></label>
                                                    <input type="file"  class="dropify"  name="prescriptions[]" accept="image/*" multiple ></input>
                                                    <x-has-error error="prescriptions" />
                                                </div>

                                        </div>
                                    <div class="row">

                                            <div class="form-group" style="margin-right: 21px;">
                                                <label for="rays">اشعات</label>
                                                <input type="file"  class="dropify"  name="rays[]" accept="image/*" multiple></input>
                                                <x-has-error error="rays" />
                                            </div>

                                            

                                            <div class="form-group" style="margin-right: 21px;">
                                                <label for="analysis">تحاليل</label>
                                                <input type="file"  class="dropify"  name="analysis[]" accept="image/*" multiple ></input>
                                                <x-has-error error="analysis" />
                                            </div>


                                            <div class="form-group" style="margin-right: 21px;">
                                                <label for="other">اخري</label>
                                                <input type="file"  class="dropify"  name="other[]"  accept="image/*" multiple></input>
                                                <x-has-error error="other" />
                                            </div>

                                    </div>


                                </fieldset>
                            </div>

                            <div id="transformation_clinic_name" style="display:none;" >
                                <fieldset class="p-4 mx-auto w-full">
                                        <legend>
                                            عمل تحويل 
                                        </legend>

                                        <div class="form-group" >
                                            <label for="transformation_clinic_name">اسم العيادة <span style="color:red">*</span></label>
                                            <select  class="form-control" name="transformation_clinic_name" >
                                                <option value="{{$data->transformation_clinic_name}}">{{$data->transformation_clinic_name}}</option>
                                                <option value="باطنه عامه">باطنه عامه</option>
                                                <option value="باطنه قلب">باطنه قلب</option>
                                                <option value="غدد و سكر">غدد و سكر</option>
                                                <option value="حساسيه و مناعه">حساسيه و مناعه</option>
                                                <option value="باطنه جهاز هضمي ">باطنه جهاز هضمي </option>
                                                <option value="باطنه كلى">باطنه كلى</option>
                                                <option value="باطنه مخ و أعصاب">باطنه مخ و أعصاب</option>
                                                <option value="اورام">اورام</option>
                                                <option value="نفسيه">نفسيه</option>
                                                <option value="عيادة النسا">عيادة النسا</option>
                                                <option value="جراحه عامه">جراحه عامه</option>
                                                <option value="جراحه مسالك">جراحه مسالك</option>
                                                <option value="جراحه مخ و اعصاب">جراحه مخ و اعصاب</option>
                                                <option value="جراحه عظام">جراحه عظام</option>
                                                <option value="إصابات ملاعب">إصابات ملاعب</option>
                                                <option value="عيادة الرمد">عيادة الرمد</option>
                                                <option value="أنف و أذن">أنف و أذن</option>
                                                <option value="تخاطب">تخاطب</option>
                                                <option value="جلديه">جلديه</option>
                                                <option value="علاج طبيعي">علاج طبيعي</option>
                                                <option value="عيادة الأسنان">عيادة الأسنان</option>

                                            </select>
                                            <x-has-error error="transformation_clinic_name" />
                                        </div>

                                </fieldset>
                            </div>

                            <div class="form-actions">
                                        <button type="submit" class="btn btn-primary pull-right">
                                                Save <i class="fa fa-arrow-circle-right"></i>
                                        </button>
                            </div>
                    </form>

                    
                </div>
            </div>
        </div>
    </div>

@if($data->images->count())
    @php
        $types = [
            1 => 'أشعة',
            2 => 'تحاليل',
            3 => 'تقرير الحالة',
            4 => 'الروشتة',
            5 => 'أخرى',
        ];
        $grouped = $data->images->groupBy('type');
    @endphp

    @foreach($types as $typeId => $typeLabel)
        @if($grouped->has($typeId))
            <p class="mt-3">{{ $typeLabel }}</p>
            <div class="container">
                <div class="row" style="flex-wrap: wrap; display:flex">
                    @foreach($grouped[$typeId] as $image)
                        <div class="col-md-3">
                            <form id="delete-form-{{ $image->id }}" method="post" action="{{ route('visits.deleteImg', ['id' => $image->id]) }}">
                                @csrf
                            </form>
                            <img src="{{ asset('storage/' . $image->image) }}" style="width: 350px; height: 300px;">
                            <button type="button" class="btn btn-danger" onclick="confirmDelete({{ $image->id }})">حذف</button>
                        </div>
                    @endforeach
                </div>
            </div>
        @endif
    @endforeach
@endif

</div>
@endsection

@section('js')
<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
<script>
    function confirmDelete(imageId) {
        Swal.fire({
            title: "هل أنت متأكد؟",
            text: "لن تتمكن من استعادة هذه الصورة بعد الحذف!",
            icon: "warning",
            showCancelButton: true,
            confirmButtonColor: "#d33",
            cancelButtonColor: "#3085d6",
            confirmButtonText: "نعم، احذفها!",
            cancelButtonText: "إلغاء"
        }).then((result) => {
            if (result.isConfirmed) {
                document.getElementById("delete-form-" + imageId).submit();
            }
        });
    }
</script>
<script>
    const visit_type = document.getElementById('visit_type').value ;
    const consultation = document.getElementById('consultation');
        const transformation_clinic_name = document.getElementById('transformation_clinic_name');
        if (visit_type == 1) {
            consultation.style.display = '';
            transformation_clinic_name.style.display = 'none';
        } else {
            consultation.style.display = 'none';
            transformation_clinic_name.style.display = '';
        }
</script>
<script>
    document.getElementById('visit_type').addEventListener('change', function () {
        const visit_type = this.value;

        const consultation = document.getElementById('consultation');
        const transformation_clinic_name = document.getElementById('transformation_clinic_name');
        if (visit_type == 1) {
            consultation.style.display = '';
            transformation_clinic_name.style.display = 'none';
        } else {
            consultation.style.display = 'none';
            transformation_clinic_name.style.display = '';
        }
    });
</script>
@endsection
