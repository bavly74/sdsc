@extends('basicdata::layouts.master')
@section('title' , 'Student Center Transformation')
@section('content')
<div class="wrap-content container" id="container">
    <section id="page-title" class="padding-top-15 padding-bottom-15" style="padding-bottom: 0px !important;">
        <div class="row">
            <div class="col-sm-8">
                <h1 class="mainTitle" style="font-weight: 700;">الطلاب</h1>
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
                            <span>الطلاب</span>
                        </a>
                    </li>
                </ul>
            </div>
            <ol class="breadcrumb" style="margin: 0 !important;">
                <li>
                    <span>Dashboard</span>
                </li>
                <li class="active">
                    <span>الطلاب</span>
                </li>
            </ol>
        </div>
    </section>
    @if(session('sucecss'))
        <div class="alert alert-success">
            {{ session('sucecss') }}
        </div>
    @endif

    @if(session('error'))
        <div class="alert alert-danger">
            {{ session('error') }}
        </div>
    @endif

    @if($errors->any())
        <div class="alert alert-danger">
            <ul>
                @foreach($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <div class="container-fluid container-fullw bg-white">

        <div class="row">
            {{-- Search --}}
            <div class="col-md-8">

                <div class="panel panel-white">

                    <div class="panel-heading">
                        <h4 class="panel-title">
                            <i class="fa fa-search"></i>
                            البحث عن الطلاب
                        </h4>
                    </div>


                    <div class="panel-body">

                        <form action="{{ route('students.index') }}" method="GET">

                            <div class="row">

                                <div class="col-md-4">
                                    <div class="form-group">
                                        <label>
                                            الرقم القومي
                                        </label>

                                        <input type="text"
                                            class="form-control"
                                            name="national_id"
                                            value="{{ request('national_id') }}"
                                            placeholder="ادخل الرقم القومي">
                                    </div>
                                </div>


                                <div class="col-md-4">
                                    <div class="form-group">

                                        <label>
                                            الاسم
                                        </label>

                                        <input type="text"
                                            class="form-control"
                                            name="name"
                                            value="{{ request('name') }}"
                                            placeholder="ادخل اسم الطالب">

                                    </div>
                                </div>


                                <div class="col-md-4">
                                    <div class="form-group">

                                        <label>
                                            الكلية
                                        </label>

                                        <select name="faculty_id" class="form-control">

                                            <option value="">
                                                -- كل الكليات --
                                            </option>

                                            @foreach($faculties as $faculty)

                                                <option value="{{ $faculty->id }}"
                                                    {{ request('faculty_id') == $faculty->id ? 'selected' : '' }}>

                                                    {{ $faculty->name_ar }}

                                                </option>

                                            @endforeach

                                        </select>

                                    </div>
                                </div>

                            </div>


                            <div class="text-right">
                                <a href="{{ route('students.index') }}"
                                class="btn btn-default mr-3">
                                    <i class="fa fa-refresh"></i>
                                    إعادة تعيين
                                </a>

                                <button type="submit" class="btn btn-primary">
                                    <i class="fa fa-search"></i>
                                    بحث
                                </button>

                            </div>


                        </form>

                    </div>

                </div>

            </div>

            {{-- Actions --}}
            <div class="col-md-4">

                <div class="panel panel-white">
                    <div class="panel-heading">
                        <h4 class="panel-title">
                            <i class="fa fa-cogs"></i>
                            العمليات
                        </h4>
                    </div>

                    <div class="panel-body">

                        @checkfor(['root' , 'students_add'])
                            <a href="{{ route('students.create') }}"
                            class="btn btn-success btn-block">
                                <i class="fa fa-user-plus"></i>
                                إضافة طالب
                            </a>
                        @endcheckfor


                        @checkfor(['root' , 'students_import'])
                            <a href="{{ route('students.import') }}"
                            class="btn btn-primary btn-block"
                            style="margin-top:10px;">
                                <i class="fa fa-file-excel-o"></i>
                                إدخال مجموعة من الطلاب
                            </a>
                        @endcheckfor

                    </div>
                </div>

            </div>

        </div>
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
                            <th class="text-center">العمليات</th>

                        </tr>
                    </thead>
                    <tbody>
                        @foreach($data as $i=>$row)
                        <tr>
                            <td class="text-center">{{++$i}}</td>
                            <td class="text-center">{{$row->name}}</td>
                            <td class="text-center">{{$row->national_id}}</td>
                            <td class="text-center">{{$row->faculty->name_ar}}</td>
                            <td class="text-center">
                                @if($row->disability_type)
                                    {{$row->disability_type}}
                                @else
                                    -
                                @endif
                            </td>
                            <td class="text-center">
                                @checkfor(['root','students_add'])
                                <a href="{{route('students.show',$row->id)}}" style="color:white" class="btn btn-success ml-4">
                                    عرض <i class="fas fa-eye"></i>
                                </a>
                                @endcheckfor

                                @checkfor(['root','students_edit'])
                                <a href="{{route('students.edit',$row->id)}}" style="color:black" class="btn btn-warning ml-4">
                                    تعديل <i class="fas fa-edit"></i>
                                </a>
                                @endcheckfor
                                @checkfor(['root','students_delete'])
                                    <a href="{{route('students.delete',$row->id)}}" onclick="deleteConfirm(event, '#');" class="btn btn-danger ml-4">
                                        حذف <i class="fas fa-trash-alt"></i>
                                    </a>
                                @endcheckfor

                                @checkfor(['root','std_center_transformation_add'])<a href="{{route('student_center_transformation.create',$row->id)}}" style="color:white" class="btn btn-primary ml-4">اضافة استمارة تحويل <i class="fas fa-plus"></i></i></a>@endcheckfor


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