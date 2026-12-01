@extends('basicdata::layouts.master')
@section('title' , 'Student Center Transformation')
@section('content')
<div class="wrap-content container" id="container">
    <section id="page-title" class="padding-top-15 padding-bottom-15" style="padding-bottom: 0px !important;">
        <div class="row">
            <div class="col-sm-8">
                <h1 class="mainTitle" style="font-weight: 700;">ملف الطلاب</h1>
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
                            <span>ملف الطلاب</span>
                        </a>
                    </li>
                </ul>
            </div>
            <ol class="breadcrumb" style="margin: 0 !important;">
                <li>
                    <span>Dashboard</span>
                </li>
                <li class="active">
                    <span>ملف الطلاب</span>
                </li>
            </ol>
        </div>
    </section><br>

    <div class="container-fluid container-fullw bg-white">
        <div class="row">
            <div class="col-md-12">
                <table class="table table-light sample_1 table-bordered">
                    <thead class="thead-light">
                        <tr>
                            <th class="text-center">#</th>
                            <th class="text-center">اسم الطالب</th>
                            <th class="text-center">الرقم القومي</th>
                            <th class="text-center">الكلية</th>
                            <th class="text-center">نوع الإعاقة</th>
                            <th class="text-center">التاريخ</th>
                            <th class="text-center">العمليات</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($data as $i=>$row)
                        <tr>
                            <td class="text-center">{{++$i}}</td>
                            <td class="text-center">{{$row->student->name}}</td>
                            <td class="text-center">{{$row->student->national_id}}</td>
                            <td class="text-center">{{$row->student->faculty->name_ar}}</td>
                            <td class="text-center">
                                   {{ $row->student->disability_type }}<br>
                            </td>
                            <td class="text-center">{{$row->date}}</td>
                            
                            <td class="text-center">
                                @checkfor(['root','std_center_transformation_show'])  <a href="{{route('student_center_transformation.show',['id'=>$row->id])}}" class="btn btn-info">عرض استمارة التحويل <i class="fa solid fa-eye"></i> </a>@endcheckfor

                                @checkfor(['root','visits_add'])<a href="{{route('visits.create',['id'=>$row->id])}}" class="btn btn-primary ml-4">إضافة زيارة <i class="fa solid fa-plus"></i></a>@endcheckfor

                                @checkfor(['root','visits_show'])<a href="{{route('visits.show',['id'=>$row->id])}}" class="btn btn-primary ml-4">عرض الزيارات <i class="fa solid fa-eye"></i></a>@endcheckfor 

                                @checkfor(['root','visits_view_std_file'])<a href="{{route('visits.stdMedicalFile',['id'=>$row->id])}}" class="btn btn-warning ml-4">الملف الطبي <i class="fa solid fa-eye"></i></a>@endcheckfor 

                            </td>
                        </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        </div>
    </div>

</div>
@endsection

@section('js')
<script>
    function deleteConfirm(event, url) {
        var result = confirm("Are you sure you want to delete this item?");
        
        if (!result) {
            event.preventDefault();
        } else {
            window.location.href = url;
        }
    }
</script>

@endsection