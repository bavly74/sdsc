
@extends('student::layouts.master')

@section('title', 'Student Profile')

@section('content')

<div class="wrap-content container" id="container">

    <section id="page-title" class="padding-top-15 padding-bottom-15"
             style="padding-bottom: 0 !important;">
        <div class="row">
            <div class="col-sm-8">
                <h1 class="mainTitle" style="font-weight: 700;">
                    الملف الشخصي للطالب
                </h1>
                <br>
                <ul class="breadcrumbs">
                    <li><a href="#"><span>You Are Here</span></a></li>
                    <li><a href="{{ route('dashboard') }}"><span>Dashboard</span></a></li>
                    <li class="active"><span>Profile</span></li>
                </ul>
            </div>
            <ol class="breadcrumb" style="margin: 0 !important;">
                <li><span>Dashboard</span></li>
                <li class="active"><span>Profile</span></li>
            </ol>
        </div>
    </section>



    @if(session('error'))
        <div class="alert alert-danger">
            {{ session('error') }}
        </div>
    @endif

    @if($errors->any())
        <div class="alert alert-danger">
            <ul style="margin-bottom: 0;">
                @foreach($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    {{-- Student Information --}}
    <div class="container-fluid container-fullw bg-white">

        <div class="row">
            <div class="col-md-12">

                <div class="panel panel-white">
                    <div class="panel-heading">
                        <h4 class="panel-title" style="font-weight: 700;">
                            <i class="fa fa-user"></i>
                            البيانات الشخصية
                        </h4>
                    </div>

                    <div class="panel-body">
                        <div class="row">

                            <div class="col-md-4 col-sm-6 form-group">
                                <label>اسم الطالب</label>
                                <p class="form-control-static">
                                    {{ $student->name ?? '-' }}
                                </p>
                            </div>

                            <div class="col-md-4 col-sm-6 form-group">
                                <label>الرقم القومي</label>
                                <p class="form-control-static">
                                    {{ $student->national_id ?? '-' }}
                                </p>
                            </div>

                            <div class="col-md-4 col-sm-6 form-group">
                                <label>النوع</label>
                                <p class="form-control-static">
                                    {{ $student->gender ?? '-' }}
                                </p>
                            </div>

                            <div class="col-md-4 col-sm-6 form-group">
                                <label>البريد الإلكتروني</label>
                                <p class="form-control-static">
                                    {{ $student->email ?? '-' }}
                                </p>
                            </div>

                            <div class="col-md-4 col-sm-6 form-group">
                                <label>رقم الهاتف</label>
                                <p class="form-control-static">
                                    {{ $student->phone ?? '-' }}
                                </p>
                            </div>

                            <div class="col-md-4 col-sm-6 form-group">
                                <label>رقم هاتف ولي الأمر</label>
                                <p class="form-control-static">
                                    {{ $student->parent_phone ?? '-' }}
                                </p>
                            </div>

                        </div>
                    </div>
                </div>

                {{-- Academic Information --}}
                <div class="panel panel-white">
                    <div class="panel-heading">
                        <h4 class="panel-title" style="font-weight: 700;">
                            <i class="fa fa-graduation-cap"></i>
                            البيانات الدراسية
                        </h4>
                    </div>

                    <div class="panel-body">
                        <div class="row">

                            <div class="col-md-4 col-sm-6 form-group">
                                <label>الكلية</label>
                                <p class="form-control-static">
                                    {{ $student->faculty->name ?? $student->faculty_id ?? '-' }}
                                </p>
                            </div>

                            <div class="col-md-4 col-sm-6 form-group">
                                <label>الفرقة الدراسية</label>
                                <p class="form-control-static">
                                    {{ $student->level ?? '-' }}
                                </p>
                            </div>

                            <div class="col-md-4 col-sm-6 form-group">
                                <label>مجموع الثانوية العامة</label>
                                <p class="form-control-static">
                                    {{ $student->high_school_degree ?? '-' }}
                                </p>
                            </div>

                            <div class="col-md-4 col-sm-6 form-group">
                                <label>درجة الذكاء IQ</label>
                                <p class="form-control-static">
                                    {{ $student->iq ?? '-' }}
                                </p>
                            </div>

                        </div>
                    </div>
                </div>

                {{-- Disability Information --}}
                <div class="panel panel-white">
                    <div class="panel-heading">
                        <h4 class="panel-title" style="font-weight: 700;">
                            <i class="fa fa-info-circle"></i>
                            بيانات الإعاقة والخدمات
                        </h4>
                    </div>

                    <div class="panel-body">
                        <div class="row">

                            <div class="col-md-6 form-group">
                                <label>نوع الإعاقة</label>
                                <p class="form-control-static">
                                    {{ $student->disability_type ?? '-' }}
                                </p>
                            </div>

                            <div class="col-md-6 form-group">
                                <label>وصف الإعاقة</label>
                                <p class="form-control-static">
                                    {{ $student->disability_description ?? '-' }}
                                </p>
                            </div>

                            <div class="col-md-6 form-group">
                                <label>الخدمات المتاحة</label>
                                <p class="form-control-static">
                                    {{ $student->availability_services ?? '-' }}
                                </p>
                            </div>

                            <div class="col-md-6 form-group">
                                <label>متابعة الطالب بالمركز</label>
                                <p class="form-control-static">
                                    {{ $student->follows_in_center == 1 ? 'نعم' : 'لا' }}
                                </p>
                            </div>

                        </div>
                    </div>
                </div>

                {{-- Uploaded Documents --}}
                <div class="panel panel-white">
                    <div class="panel-heading">
                        <h4 class="panel-title" style="font-weight: 700;">
                            <i class="fa fa-file"></i>
                            المستندات المرفوعة
                        </h4>
                    </div>

                    <div class="panel-body">
                        <div class="row">

                            @foreach([
                                'national_id_image' => 'صورة الرقم القومي',
                                'high_school_degree_image' => 'شهادة الثانوية العامة',
                                'medical_report_image' => 'التقرير الطبي'
                            ] as $field => $label)

                                <div class="col-md-4 col-sm-6 form-group">
                                    <label>{{ $label }}</label>
                                    <br>

                                    @if($student->$field)
                                        <a href="{{ asset('storage/'.$student->$field) }}"
                                           target="_blank"
                                           class="btn btn-default btn-sm">
                                            <i class="fa fa-eye"></i>
                                            عرض المستند
                                        </a>
                                    @else
                                        <span class="text-muted">
                                            لم يتم رفع المستند
                                        </span>
                                    @endif
                                </div>

                            @endforeach

                        </div>
                    </div>
                </div>

            </div>
        </div>
    </div>

    {{-- Editable Information --}}
    <div class="container-fluid container-fullw bg-white">

        <div class="row">
            <div class="col-md-12">

                <div class="panel panel-white">

                    <div class="panel-heading">
                        <h4 class="panel-title" style="font-weight: 700;">
                            <i class="fa fa-edit"></i>
                            تعديل بيانات التواصل
                        </h4>
                    </div>

                    <div class="panel-body">

                        <form action="{{route('student.profile.update')}}"
                              method="POST">

                            @csrf
                            @method('PUT')

                            <div class="row">

                                <div class="col-md-6 form-group">
                                    <label>رقم الهاتف</label>
                                    <input type="text"
                                           name="phone"
                                           class="form-control"
                                           value="{{ old('phone', $student->phone) }}"
                                           required>
                                </div>

                                <div class="col-md-6 form-group">
                                    <label>رقم هاتف ولي الأمر</label>
                                    <input type="text"
                                           name="parent_phone"
                                           class="form-control"
                                           value="{{ old('parent_phone', $student->parent_phone) }}"
                                           required>
                                </div>

                            </div>

                            <button type="submit" class="btn btn-primary">
                                <i class="fa fa-save"></i>
                                حفظ بيانات التواصل
                            </button>

                        </form>

                    </div>
                </div>

                {{-- Change Password --}}
                <div class="panel panel-white">

                    <div class="panel-heading">
                        <h4 class="panel-title" style="font-weight: 700;">
                            <i class="fa fa-lock"></i>
                            تغيير كلمة المرور
                        </h4>
                    </div>

                    <div class="panel-body">

                        <form action="{{route('student.profile.updatePassword')}}"
                              method="POST">

                            @csrf
                            @method('PUT')

                            <div class="row">

                                <div class="col-md-4 form-group">
                                    <label>كلمة المرور الحالية</label>
                                    <input type="password"
                                           name="current_password"
                                           class="form-control"
                                           required>
                                </div>

                                <div class="col-md-4 form-group">
                                    <label>كلمة المرور الجديدة</label>
                                    <input type="password"
                                           name="password"
                                           class="form-control"
                                           required>
                                </div>

                                <div class="col-md-4 form-group">
                                    <label>تأكيد كلمة المرور الجديدة</label>
                                    <input type="password"
                                           name="password_confirmation"
                                           class="form-control"
                                           required>
                                </div>

                            </div>

                            <button type="submit" class="btn btn-warning">
                                <i class="fa fa-key"></i>
                                تغيير كلمة المرور
                            </button>

                        </form>

                    </div>
                </div>

            </div>
        </div>
    </div>

</div>

@endsection
