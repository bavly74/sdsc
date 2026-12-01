@extends('basicdata::layouts.master')
@section('title' , 'Edit Student Transformation')
@section('content')
<div class="wrap-content container" id="container">
     <!-- start: PAGE TITLE -->
     <section id="page-title" class="padding-top-15 padding-bottom-15" style="padding-bottom: 0px !important;">
        <div class="row">
            <div class="col-sm-8">
                <h1 class="mainTitle" style="font-weight: 700;">استمارة التحويل الى مستشفى الطلاب</h1>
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
                            <span>std Center Transformation</span>
                        </a>
                    </li>
                    <li>
                        <a href="#">
                            <span>Edit Student Transformation</span>
                        </a>
                    </li>
                </ul>
            </div>
            <ol class="breadcrumb" style="margin: 0 !important;">
                <li>
                    <span>Dashboard</span>
                </li>
                <li class="active">
                    <span>استمارة التحويل الى مستشفى الطلاب</span>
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
                    <form action="{{ route('student_center_transformation.update',$data->id) }}" method="POST" enctype="multipart/form-data" >
                            @method('patch')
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
                                                <td>{{ $data->student->name }}</td>
                                            </tr>
                                            <tr>
                                                <th>الرقم القومي</th>
                                                <td>{{ $data->student->national_id }}</td>
                                            </tr>
                                            <tr>
                                                <th>الكلية</th>
                                                <td>{{ $data->student->faculty->name_ar }}</td>
                                            </tr>
                                            <tr>
                                                <th>الفرقة</th>
                                                <td>{{ $data->student->level }}</td>
                                            </tr>
                                            <tr>
                                                <th>الهاتف</th>
                                                <td>{{ $data->student->phone }}</td>
                                            </tr>
                                            <tr>
                                                <th>هاتف ولي الأمر</th>
                                                <td>{{ $data->student->parent_phone ?? '-' }}</td>
                                            </tr>
                                            <tr>
                                                <th>نوع الإعاقة</th>
                                                <td>{{ $data->student->disability_type ?? '-' }}</td>
                                            </tr>
                                            <tr>
                                                <th>وصف الإعاقة</th>
                                                <td>{{ $data->student->disability_description ?? '-' }}</td>
                                            </tr>
                                            <tr>
                                                <th>النوع</th>
                                                <td>{{ $data->student->gender == 1 ? 'ذكر' : 'أنثى' }}</td>
                                            </tr>
                                            <tr>
                                                <th>IQ</th>
                                                <td>{{ $data->student->iq ?? '-' }}</td>
                                            </tr>
                                            <tr>
                                                <th>الخدمات المتاحة</th>
                                                <td>{{ $data->student->availability_services ?? '-' }}</td>
                                            </tr>
                                            <tr>
                                                <th>يتابع في المركز</th>
                                                <td>{{ $data->student->follows_in_center == 1 ? 'نعم' : 'لا' }}</td>
                                            </tr>
                                            <tr>
                                                <th>مجموع الثانوية العامة</th>
                                                <td>{{ $data->student->high_school_degree ?? '-' }}</td>
                                            </tr>
                                        </tbody>
                                    </table>
                                </div>

                            </fieldset><br>

                            <fieldset class="p-4 mx-auto w-full">
                                <legend>
                                   التاريخ
                                </legend>
                                <div class="row">
                                    
                                            <div class="form-group" >
                                                 <label for="date">التاريخ <span style="color: red;">*</span></label>
                                                <input type="date" class="form-control" name="date" value="{{ old('date',$data->date) }}" >
                                                <x-has-error error="date" />
                                            </div>
                                   

                                </div>
                            </fieldset><br>

                            <fieldset class="p-4 mx-auto w-full">
                                <legend>
                                    الاجراءات 
                                </legend>
                                <div class="row">

                                        <div class="form-group" style="margin-right: 21px;">
                                            <label for="organization"> الجهة <span style="color: red;">*</span></label>
                                            <select name="organization" class="form-control">
                                                <option {{$data->organization == 'مركز الطب النفسي' ? 'selected' : ''}} value="مركز الطب النفسي">مركز الطب النفسي</option>
                                                <option {{$data->organization == 'مستشفي الطلاب' ? 'selected' : ''}} value="مستشفي الطلاب">مستشفي الطلاب</option>
                                            </select>
                                        </div>
                                        

                                        <div class="form-group" style="margin-right: 21px;">
                                            <label for="organization_action">المطلوب عمله من الجهة <span style="color: red;">*</span></label>
                                            <textarea class="form-control " cols="10" rows="6" name="organization_action" >{{old('organization_action',$data->organization_action)}}</textarea>
                                            <x-has-error error="organization_action" />
                                        </div>

                                        <div class="form-group" style="margin-right: 21px;">
                                            <label for="transformation_file">خطاب التحويل <span style="color: red;">*</span></label>
                                            <input type="file" name="transformation_file" class="form-control" >
                                            <x-has-error error="transformation_file" />
                                            
                                        </div>
                                        <a href="{{asset('storage/'.$data->transformation_file)}}">View File</a>


                                </div>

                                <div class="form-actions">
                                        <button type="submit" class="btn btn-primary pull-right">
                                                Save <i class="fa fa-arrow-circle-right"></i>
                                        </button>
                                </div>

                            </fieldset>
                    </form>
                </div>
            </div>
        </div>
    </div>

</div>
@endsection
