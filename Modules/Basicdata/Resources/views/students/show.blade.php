
@extends('basicdata::layouts.master')

@section('title', 'Student Details')

@section('content')

@php
    // Disability type is stored as longText, possibly comma-separated or JSON.
    $disabilityTypes = $student->disability_type;

    if (is_string($disabilityTypes)) {
        $decoded = json_decode($disabilityTypes, true);

        $disabilityTypes = is_array($decoded)
            ? $decoded
            : explode(',', $disabilityTypes);
    }

    $disabilityTypes = is_array($disabilityTypes)
        ? $disabilityTypes
        : [];

    // Devices
    $devices = $student->use_device;

    if (is_string($devices)) {
        $devices = json_decode($devices, true) ?: [];
    }

    $devices = is_array($devices) ? $devices : [];

    $documents = [
        'national_id_image' => 'صورة بطاقة الرقم القومي',
        'service_image' => 'صورة إثبات الإعاقة',
        'medical_report_image' => 'التقرير الطبي',
        'psychological_report_image' => 'التقرير النفسي',
        'iq_test_image' => 'اختبار الذكاء',
    ];
@endphp

<div class="wrap-content container">

    <section id="page-title" class="padding-top-15 padding-bottom-15">
        <div class="row">
            <div class="col-md-8">
                <h2>بيانات الطالب</h2>
            </div>

            <div class="col-md-4 text-right">
                <a href="{{ route('students.index') }}" class="btn btn-default">
                    <i class="fa fa-arrow-right"></i> رجوع
                </a>

                <a href="{{ route('students.edit', $student->id) }}" class="btn btn-primary">
                    <i class="fa fa-edit"></i> تعديل البيانات
                </a>
            </div>
        </div>
    </section>

    {{-- Personal Information --}}
    <div class="panel panel-default">
        <div class="panel-heading">
            <h4>البيانات الشخصية</h4>
        </div>

        <div class="panel-body">
            <div class="row">

                <div class="col-md-4 form-group">
                    <strong>اسم الطالب:</strong>
                    <p>{{ $student->name ?? '—' }}</p>
                </div>

                <div class="col-md-4 form-group">
                    <strong>الرقم القومي:</strong>
                    <p>{{ $student->national_id ?? '—' }}</p>
                </div>

                <div class="col-md-4 form-group">
                    <strong>النوع:</strong>
                    <p>{{ $student->gender ?? '—' }}</p>
                </div>

                <div class="col-md-4 form-group">
                    <strong>تاريخ الميلاد:</strong>
                    <p>
                        {{ $student->birth_date
                            ? \Carbon\Carbon::parse($student->birth_date)->format('Y-m-d')
                            : '—' }}
                    </p>
                </div>

                <div class="col-md-4 form-group">
                    <strong>رقم الهاتف:</strong>
                    <p>{{ $student->phone ?? '—' }}</p>
                </div>

                <div class="col-md-4 form-group">
                    <strong>البريد الإلكتروني:</strong>
                    <p>{{ $student->email ?? '—' }}</p>
                </div>

                <div class="col-md-4 form-group">
                    <strong>هاتف ولي الأمر:</strong>
                    <p>{{ $student->parent_phone ?? '—' }}</p>
                </div>

            </div>
        </div>
    </div>

    {{-- Academic Information --}}
    <div class="panel panel-default">
        <div class="panel-heading">
            <h4>البيانات الدراسية</h4>
        </div>

        <div class="panel-body">
            <div class="row">

                <div class="col-md-4 form-group">
                    <strong>الكلية:</strong>
                    <p>{{ optional($student->faculty)->name ?? $student->faculty_id ?? '—' }}</p>
                </div>

                <div class="col-md-4 form-group">
                    <strong>القسم:</strong>
                    <p>{{ optional($student->department)->name ?? $student->department_id ?? '—' }}</p>
                </div>

                <div class="col-md-4 form-group">
                    <strong>المستوى الدراسي:</strong>
                    <p>{{ $student->level ?? '—' }}</p>
                </div>

                <div class="col-md-4 form-group">
                    <strong>كود الجامعة:</strong>
                    <p>{{ $student->university_code ?? '—' }}</p>
                </div>

                <div class="col-md-4 form-group">
                    <strong>نوع الثانوية العامة:</strong>
                    <p>{{ $student->high_school_type ?? '—' }}</p>
                </div>

                <div class="col-md-4 form-group">
                    <strong>مجموع الثانوية العامة:</strong>
                    <p>{{ $student->high_school_degree ?? '—' }}</p>
                </div>

            </div>
        </div>
    </div>

    {{-- Disability Information --}}
    <div class="panel panel-default">
        <div class="panel-heading">
            <h4>بيانات الإعاقة</h4>
        </div>

        <div class="panel-body">

            <div class="form-group">
                <strong>أنواع الإعاقة:</strong>
                <div>
                    @forelse($disabilityTypes as $type)
                        <span class="label label-info" style="display:inline-block; margin:3px; padding:6px;">
                            {{ trim($type) }}
                        </span>
                    @empty
                        —
                    @endforelse
                </div>
            </div>

            <hr>

            <div class="row">

                <div class="col-md-4 form-group">
                    <strong>يستخدم كرسي متحرك:</strong>
                    <p>
                        {{ $student->use_wheelchair ? 'نعم' : 'لا' }}
                    </p>
                </div>

                <div class="col-md-4 form-group">
                    <strong>نوع الكرسي المتحرك:</strong>
                    <p>{{ $student->wheelchair_type ?? '—' }}</p>
                </div>

                <div class="col-md-4 form-group">
                    <strong>يستخدم عصا بيضاء:</strong>
                    <p>
                        {{ $student->use_white_stick ? 'نعم' : 'لا' }}
                    </p>
                </div>

                <div class="col-md-12 form-group">
                    <strong>الأجهزة المساعدة المستخدمة:</strong>
                    <div>
                        @forelse($devices as $device)
                            <span class="label label-success" style="display:inline-block; margin:3px; padding:6px;">
                                {{ $device }}
                            </span>
                        @empty
                            —
                        @endforelse
                    </div>
                </div>

                <div class="col-md-12 form-group">
                    <strong>وصف الإعاقة:</strong>
                    <p>{{ $student->disability_description ?? '—' }}</p>
                </div>

                <div class="col-md-4 form-group">
                    <strong>درجة الذكاء (IQ):</strong>
                    <p>{{ $student->iq ?? '—' }}</p>
                </div>

            </div>
        </div>
    </div>

    {{-- Additional Information --}}
    <div class="panel panel-default">
        <div class="panel-heading">
            <h4>بيانات إضافية</h4>
        </div>

        <div class="panel-body">
            <div class="row">

                <div class="col-md-4 form-group">
                    <strong>الخدمات المتاحة:</strong>
                    <p>{{ $student->availability_services ?? '—' }}</p>
                </div>

                <div class="col-md-4 form-group">
                    <strong>يتابع في المركز:</strong>
                    <p>{{ $student->follows_in_center ?? '—' }}</p>
                </div>

            </div>
        </div>
    </div>

    {{-- Uploaded Documents --}}
    <div class="panel panel-default">
        <div class="panel-heading">
            <h4>المستندات المرفقة</h4>
        </div>

        <div class="panel-body">
            <div class="row">

                @foreach($documents as $field => $label)
                    <div class="col-md-6 form-group">
                        <strong>{{ $label }}:</strong>

                        @if($student->$field)
                            <p>
                                <a href="{{ asset('storage/'.$student->$field) }}"
                                   target="_blank"
                                   class="btn btn-sm btn-info">
                                    <i class="fa fa-eye"></i>
                                    عرض الملف
                                </a>
                            </p>
                        @else
                            <p>لم يتم إرفاق الملف</p>
                        @endif
                    </div>
                @endforeach

            </div>
        </div>
    </div>

@if($student->is_approved == 0)

    <form action="{{ route('students.toggle', $student->id) }}"
          method="POST">

        @csrf
        @method('PATCH')

        <button type="submit"
                name="is_approved"
                value="1"
                class="btn btn-success"
                onclick="return confirm('هل أنت متأكد من قبول الطالب؟')">
            <i class="fa fa-check"></i> قبول الطالب
        </button>

        <button type="submit"
                name="is_approved"
                value="2"
                class="btn btn-danger"
                onclick="return confirm('هل أنت متأكد من رفض الطالب؟')">
            <i class="fa fa-times"></i> رفض الطالب
        </button>

    </form>

@endif

</div>




@endsection
