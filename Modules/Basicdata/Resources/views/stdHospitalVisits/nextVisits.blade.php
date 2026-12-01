@extends('basicdata::layouts.master')
@section('title' , 'Student Center Transformation')
@section('content')
<div class="wrap-content container" id="container">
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
                        <a href="{{ route('dashboard') }}">
                            <span>Dashboard</span>
                        </a>
                    </li>
                    <li>
                        <a href="#">
                            <span>استمارة التحويل الى مستشفى الطلاب</span>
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

    <div class="container-fluid container-fullw bg-white">
        <div class="row">
            <div class="col-md-12">
                @checkfor(['root' , 'std_center_transformation_add'])
                <h5 class="over-title margin-bottom-15">
                    <a href="{{ route('student_center_transformation.create' , ['type' => request()->type]) }}" class="btn btn-success">إضافة استمارة التحويل 
                    </a>
                </h5>
                @endcheckfor
                <table class="table table-light sample_1 table-bordered">
                    <thead class="thead-light">
                        <tr>
                            <th class="text-center">#</th>
                            <th class="text-center">تاريخ التشخيص</th>
                            <th class="text-center">اسم الطالب</th>
                            <th class="text-center">السن</th>
                            <th class="text-center">الرقم القومي</th>
                            <th class="text-center">الكلية</th>
                            <th class="text-center">نوع الإعاقة</th>
                            <th class="text-center">الزيارة القادمة</th>


                        </tr>
                    </thead>
                    <tbody>
                        @foreach($data as $i=>$row)
                        <tr>
                            <td class="text-center">{{++$i}}</td>
                            <td class="text-center">{{$row->date}}</td>
                            <td class="text-center">{{$row->student->name}}</td>
                            <td class="text-center">{{$row->student->age}}</td>
                            <td class="text-center">{{$row->student->national_id}}</td>
                            <td class="text-center">{{$row->student->faculty->name_ar}}</td>
                            <td class="text-center">{{$row->student->disability_type}}</td>
                            <td class="text-center">{{$row->date_of_next_visit}}</td>

                        </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        </div>
    </div>

</div>
@endsection