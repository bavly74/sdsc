@extends('basicdata::layouts.master')

@section('title', 'ادخال مجموعة من الطلاب بتحميل ملف Excel')

@section('content')

<div class="wrap-content container" id="container">

    <section id="page-title" class="padding-top-15 padding-bottom-15">
        <div class="row">
            <div class="col-sm-8">
                <h1 class="mainTitle">
                    <i class="fa fa-users"></i>
                    ادخال مجموعة من الطلاب
                </h1>

                <ul class="breadcrumbs">
                    <li><a href="{{ route('dashboard') }}">Dashboard</a></li>
                    <li>ادخال مجموعة من الطلاب</li>
                </ul>
            </div>
        </div>
    </section>

    {{-- Success / Error Messages --}}
    @if(session('error'))
        <div class="alert alert-danger">
            <i class="fa fa-times-circle"></i>
            {{ session('error') }}
        </div>
    @endif

    @if($errors->any())
        <div class="alert alert-danger">
            <strong>يرجى مراجعة الأخطاء التالية:</strong>
            <ul style="margin-top:10px;">
                @foreach($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif


    <div class="panel panel-white">

        <div class="panel-heading">
            <h4 class="panel-title">
                <i class="fa fa-file-excel-o text-success"></i>
                استيراد بيانات الطلاب من ملف Excel
            </h4>
        </div>

        <div class="panel-body">

            <div class="alert alert-info" style="font-size: 16px;
                direction: rtl;
                padding: 25px;">
                <h4 style="margin-top:0">
                    <i class="fa fa-info-circle"></i>
                    تعليمات هامة
                </h4>

                <ul style="list-style: disc !important;margin-bottom:0">
                    <li>يرجى تحميل ملف اكسيل المخصص واستخدامه كما هو دون تعديل شكل الملف</li>
                    <li>عدم تعديل ترتيب الأعمدة أو أسماء الأعمدة</li>
                    <li>يجب ادخال رقم التعريف الخاص بكل كلية و ليس اسم الكلية من خلال الاطلاع علي ملف اكواد الكليات</li>
                    <li>تأكد من صحة جميع بيانات الطلاب قبل رفع الملف</li>
                </ul>
            </div>

            <div class="row" style="margin-bottom:25px;">

                <div class="col-md-6">
                    <a href="{{ asset('excel/sdsc.xlsx') }}"
                       class="btn btn-success btn-block"
                       target="_blank">
                        <i class="fa fa-download"></i>
                        تحميل نموذج Excel
                    </a>
                </div>

                <div class="col-md-6">
                    <a href="{{ asset('pic/sdsc-faculties.jpeg') }}"
                       class="btn btn-info btn-block"
                       target="_blank">
                        <i class="fa fa-image"></i>
                        عرض ملف أكواد الكليات
                    </a>
                </div>

            </div>

            <form action="{{ route('students.import') }}"
                  method="POST"
                  enctype="multipart/form-data">

                @csrf

                <div class="form-group">
                    <label>
                        <i class="fa fa-upload"></i>
                        اختر ملف Excel
                    </label>

                    <input type="file"
                           name="file"
                           class="form-control"
                           accept=".xls,.xlsx"
                           required>
                </div>

                <hr>

                <button type="submit" class="btn btn-primary">
                
                    رفع واستيراد الطلاب
                </button>

            </form>

        </div>
    </div>

</div>

@endsection