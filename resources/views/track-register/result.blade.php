@extends('layouts.master')
@section('title' , 'Registration Result')

@section('content')
<div class="rs-breadcrumbs bg7 breadcrumbs-overlay">
    <div class="breadcrumbs-inner">
        <div class="container">
            <div class="row">
                <div class="col-md-12 text-center">
                    <h1 class="page-title">@lang('lang.Registration status')</h1>
                    <ul>
                        <li>
                            <a class="active" href="{{ route('homePage') }}">@lang('lang.home')</a>
                        </li>
                        <li>@lang('lang.Registration status')</li>
                    </ul>
                </div>
            </div>
        </div>
    </div>
</div>

<div class="container py-5" dir="rtl">

    <div class="row justify-content-center">
        <div class="col-md-9">

            <div class="card shadow-sm border-0">

                <div class="card-header bg-white p-4">
                    <h4 class="mb-1">بيانات الطالب</h4>
                    <p class="text-muted mb-0">
                        نتيجة الاستعلام عن طلب التسجيل
                    </p>
                </div>

                <div class="card-body p-4">

                    {{-- Application Status --}}
                    <div class="alert {{ $student->is_approved ? 'alert-success' : 'alert-warning' }} text-center mb-4">

                        @if($student->is_approved)
                            <h5 class="mb-1">تم قبول طلب التسجيل بنجاح</h5>
                            <p class="mb-0">يمكنك متابعة الإجراءات التالية الخاصة بالتسجيل.</p>
                        @else
                            <h5 class="mb-1">طلبك قيد المراجعة</h5>
                            <p class="mb-0">تم استلام بياناتك، وسيتم إخطارك عند الانتهاء من مراجعتها.</p>
                        @endif

                    </div>

                    {{-- Student Information --}}
                    <h5 class="mb-3">البيانات الأساسية</h5>

                    <div class="row">

                        <div class="col-md-6 mb-3">
                            <label class="text-muted">اسم الطالب</label>
                            <p>{{ $student->name }}</p>
                        </div>

                        <div class="col-md-6 mb-3">
                            <label class="text-muted">الرقم القومي</label>
                            <p>
                                {{ $student->national_id }}
                            </p>
                        </div>

                        <div class="col-md-6 mb-3">
                            <label class="text-muted">تاريخ الميلاد</label>
                            <p>{{ $student->birth_date }}</p>
                        </div>

                        <div class="col-md-6 mb-3">
                            <label class="text-muted">النوع</label>
                            <p>{{ $student->gender }}</p>
                        </div>

                        <div class="col-md-6 mb-3">
                            <label class="text-muted">الكلية</label>
                            <p>{{ $student->faculty->name_ar ?? '-' }}</p>
                        </div>

                        <div class="col-md-6 mb-3">
                            <label class="text-muted">القسم</label>
                            <p>{{ $student->department->name_arabic ?? '-' }}</p>
                        </div>

                        <div class="col-md-6 mb-3">
                            <label class="text-muted">رقم الهاتف</label>
                            <p>{{ $student->phone }}</p>
                        </div>

                        <div class="col-md-6 mb-3">
                            <label class="text-muted">الفرقة الدراسية</label>
                            <p>{{ $student->level ?? '-' }}</p>
                        </div>

                    </div>

                    <hr>

                    <div class="text-center">
                        <a href="{{route('student.followRegisterStatus')}}"
                           class="btn btn-outline-primary">
                            استعلام جديد
                        </a>
                    </div>

                </div>
            </div>

        </div>
    </div>
</div>
@endsection