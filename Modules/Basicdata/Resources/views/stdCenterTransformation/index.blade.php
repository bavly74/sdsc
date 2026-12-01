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

        <div class="row mt-3">

            <form action="{{ route('student_center_transformation.index') }}" method="GET">

                    <div class="form-group col-md-4 mb-3">
                        <label for="organization" class="font-weight-bold">الجهة</label>
                        <select class="form-control" id="organization" name="organization">
                            <option value="">اختر ...</option>
                            <option value="مستشفي الطلاب"
                                {{ request('organization') == 'مستشفي الطلاب' ? 'selected' : '' }}>
                                مستشفي الطلاب
                            </option>
                            <option value="مركز الطب النفسي"
                                {{ request('organization') == 'مركز الطب النفسي' ? 'selected' : '' }}>
                                مركز الطب النفسي
                            </option>
                        </select>
                    </div>

                    <div class="form-group col-md-4 mb-3">
                        <label for="faculty_id" class="font-weight-bold">الكلية</label>
                        <select class="form-control" id="faculty_id" name="faculty_id">
                            <option value="">اختر ...</option>
                            @foreach($faculties as $faculty)
                                <option value="{{ $faculty->id }}"
                                    {{ request('faculty_id') == $faculty->id ? 'selected' : '' }}>
                                    {{ $faculty->name_ar }}
                                </option>
                            @endforeach
                        </select>
                    </div>

                    <div class="form-group col-md-4 d-flex align-items-end mb-3" style="margin-top:25px">
                        <button type="submit" class="btn btn-primary mr-2">
                            <i class="fa fa-search"></i> بحث
                        </button>

                        <a href="{{ route('student_center_transformation.index') }}" class="btn btn-secondary">
                            <i class="fa fa-refresh"></i> إعادة تعيين
                        </a>
                    </div>

            </form>
        </div>

      
    <div class="container-fluid container-fullw bg-white">
        <div class="row">
            <div class="col-md-12">

                <table class="table table-light sample_1 table-bordered">
                    <thead class="thead-light">
                        <tr>
                            <th class="text-center">#</th>
                            <th class="text-center">التاريخ</th>
                            <th class="text-center">اسم الطالب</th>
                            <th class="text-center">الرقم القومي</th>
                            <th class="text-center">الكلية</th>
                            <th class="text-center">نوع الإعاقة</th>
                            <th class="text-center">الجهة</th>
                            <th class="text-center">العمليات</th>

                        </tr>
                    </thead>
                    <tbody>
                        @foreach($data as $i=>$row)
                        <tr>
                            <td class="text-center">{{++$i}}</td>
                            <td class="text-center">{{$row->date}}</td>
                            <td class="text-center">{{$row->student->name}}</td>
                            <td class="text-center">{{$row->student->national_id}}</td>
                            <td class="text-center">{{$row->student->faculty->name_ar}}</td>
                            <td class="text-center">
                               {{$row->student->disability_type}}
                            </td>
                            <td class="text-center">
                               {{$row->organization}}
                            </td>
                            <td class="text-center">
                                @checkfor(['root','std_center_transformation_show'])<a href="{{route('student_center_transformation.show',['id'=>$row->id])}}" class="btn btn-info">عرض <i class="fa solid fa-eye"></i> </a>@endcheckfor
                                @checkfor(['root','std_center_transformation_edit'])<a href="{{route('student_center_transformation.edit',['id'=>$row->id])}}" style="color:black" class="btn btn-warning ml-4">تعديل استمارة التحويل <i class="fas fa-edit"></i></i></a>@endcheckfor
                                @checkfor(['root','std_center_transformation_delete'])
                                    <a href="#" onclick="deleteConfirm(event, '{{ route('student_center_transformation.delete', ['id' => $row->id]) }}');" class="btn btn-danger ml-4">
                                        حذف <i class="fas fa-trash-alt"></i>
                                    </a>
                                @endcheckfor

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