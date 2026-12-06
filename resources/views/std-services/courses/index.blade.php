@extends('layouts.master')

@section('title', 'خدمات الدورات')

@section('content')
<div class="rs-breadcrumbs bg7 breadcrumbs-overlay">
    <div class="breadcrumbs-inner">
        <div class="container">
            <div class="row">
                <div class="col-md-12 text-center">
                    <h1 class="page-title">خدمات الدورات</h1>
                    <ul>
                        <li>
                            <a class="active" href="{{ route('homePage') }}">
                                @lang('lang.home')
                            </a>
                        </li>
                        <li>خدمات الدورات</li>
                    </ul>
                </div>
            </div>
        </div>
    </div>
</div>

<div class="container" style="padding: 40px 0;">


        @if(session('success'))
            <div class="alert alert-success text-center">
                {{ session('success') }}
            </div>
        @endif

        @if(session('error'))
            <div class="alert alert-danger text-center">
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


        @if($courses->isEmpty())

            <div class="alert alert-info text-center">
                لا توجد دورات متاحة للتسجيل في الوقت الحالي.
            </div>

        @else

            <div class="panel panel-primary">
                <div class="panel-heading">
                    <h3 class="panel-title">تسجيل في دورة تدريبية</h3>
                </div>

                <div class="panel-body">

                    <form action="{{ route('student-services.courses.store') }}"
                    dir="rtl"
                          method="POST">

                        @csrf

                        {{-- Course Selection --}}
                        <div class="form-group">
                            <label>اختر الدورة التدريبية <span class="text-danger">*</span></label>

                            <select name="course_id"
                                    id="course_id"
                                    class="form-control"
                                    required>

                                <option value="">اختر الدورة</option>

                                @foreach($courses as $course)
                                    @php
                                        $availableSeats = max(
                                            0,
                                            $course->total_number_of_students - $course->registrations->count()
                                        );
                                    @endphp

                                    <option value="{{ $course->id }}"
                                        data-name="{{ $course->name }}"
                                        data-description="{{ $course->description }}"
                                        data-target="{{ $course->target_audience }}"
                                        data-days="{{ implode(',', $course->days ?? []) }}"
                                        data-duration="{{ $course->duration }}"
                                        data-total="{{ $course->total_number_of_students }}"
                                        data-available="{{ $availableSeats }}"
                                        data-date="{{ $course->date->format('Y-m-d') }}"
                                        {{ old('course_id') == $course->id ? 'selected' : '' }}>

                                        {{ $course->name }} (المقاعد المتاحة: {{ $availableSeats }})

                                    </option>
                                @endforeach

                            </select>

                            @error('course_id')
                                <span class="text-danger">{{ $message }}</span>
                            @enderror
                        </div>

                        {{-- Course Details --}}
                        <div id="courseDetails"
                             class="well"
                             style="display: none; background: #f8f9fa;">

                            <h4 style="margin-top: 0; color: #337ab7;">
                                تفاصيل الدورة
                            </h4>

                            <div class="row">

                                <div class="col-md-6">
                                    <p><strong>اسم الدورة:</strong> <span id="detailName"></span></p>
                                </div>

                                <div class="col-md-6">
                                    <p><strong>الفئة المستهدفة:</strong> <span id="detailTarget"></span></p>
                                </div>

                                <div class="col-md-6">
                                    <p><strong>الأيام:</strong> <span id="detailDays"></span></p>
                                </div>

                                <div class="col-md-6">
                                    <p><strong>المدة:</strong> <span id="detailDuration"></span></p>
                                </div>

                                <div class="col-md-6">
                                    <p><strong>تاريخ البداية:</strong> <span id="detailDate"></span></p>
                                </div>

                                <div class="col-md-6">
                                    <strong>إجمالي عدد الطلاب:</strong>
                                    <span id="detailTotal"></span>
                                </div>

                                <div class="col-md-6">
                                    <strong>عدد المقاعد المتاحة:</strong>
                                    <span id="detailAvailable" class="text-success"></span>
                                </div>

                                <div class="col-md-12">
                                    <p><strong>الوصف:</strong></p>
                                    <p id="detailDescription"></p>
                                </div>

                            </div>
                        </div>

                        <hr>
                        {{-- Attended This Course Before --}}
                        <div class="form-group">
                            <label>هل سبق حضور هذه الدورة؟ <span class="text-danger">*</span></label>

                            <div>
                                <label class="radio-inline">
                                    <input type="radio"
                                        name="attended_before"
                                        value="1"
                                        {{ old('attended_before') == '1' ? 'checked' : '' }}
                                        required>
                                    نعم
                                </label>

                                <label class="radio-inline">
                                    <input type="radio"
                                        name="attended_before"
                                        value="0"
                                        {{ old('attended_before') == '0' ? 'checked' : '' }}>
                                    لا
                                </label>
                            </div>

                            @error('attended_before')
                                <span class="text-danger">{{ $message }}</span>
                            @enderror
                        </div>

                        <hr>

                        {{-- Attended Similar Courses Before --}}
                        <div class="form-group">
                            <label>هل سبق حضور دورات مشابهة؟ <span class="text-danger">*</span></label>

                            <div>
                                <label class="radio-inline">
                                    <input type="radio"
                                        name="attended_at_related_before"
                                        value="1"
                                        {{ old('attended_at_related_before') == '1' ? 'checked' : '' }}
                                        required>
                                    نعم
                                </label>

                                <label class="radio-inline">
                                    <input type="radio"
                                        name="attended_at_related_before"
                                        value="0"
                                        {{ old('attended_at_related_before') == '0' ? 'checked' : '' }}>
                                    لا
                                </label>
                            </div>

                            @error('attended_at_related_before')
                                <span class="text-danger">{{ $message }}</span>
                            @enderror
                        </div>

                        <hr>


                        {{-- Accessibility Support --}}
                        <div class="form-group">
                            <label>
                                هل تحتاج إلى أي إتاحة أو دعم أثناء حضور الدورة؟
                                <span class="text-danger">*</span>
                            </label>

                            @php
                                $supports = [
                                    'sign_language_interpreter' => 'مترجم لغة إشارة',
                                    'enlarged_printed_materials' => 'مواد مطبوعة بخط مكبر',
                                    'electronic_copy' => 'نسخة إلكترونية',
                                    'mobility_support' => 'دعم في التنقل',
                                    'no_additional_support' => 'لا أحتاج إلى دعم إضافي',
                                ];

                                $oldSupports = old('availability_needed');
                            @endphp

                            <select name="availability_needed"
                                    class="form-control"
                                
                                    required>

                                @foreach($supports as $key => $support)
                                    <option value="{{ $key }}"
                                        {{ old('availability_needed') == $key ? 'selected' : '' }}>
                                        {{ $support }}
                                    </option>
                                @endforeach

                            </select>



                            @error('availability_needed')
                                <span class="text-danger">{{ $message }}</span>
                            @enderror

                        </div>


                        <hr>

                        {{-- Additional Comments --}}
                        <div class="form-group">
                            <label>ملاحظات إضافية (اختياري)</label>

                            <textarea name="comments"
                                    class="form-control"
                                    rows="4"
                                    placeholder="اكتب أي ملاحظات إضافية...">{{ old('comments') }}</textarea>

                            @error('comments')
                                <span class="text-danger">{{ $message }}</span>
                            @enderror
                        </div>


                        <div class="text-right">
                            <button type="submit" class="btn btn-primary">
                                تسجيل <i class="fa fa-arrow-circle-right"></i>
                            </button>
                        </div>

                    </form>

                </div>
            </div>

    @endif
</div>

@endsection

@section('js')
<script>
$(document).ready(function () {

    function showCourseDetails() {

        var selected = $('#course_id option:selected');

        if (!selected.val()) {
            $('#courseDetails').hide();
            return;
        }

        var daysNames = {
            sunday: 'الأحد',
            monday: 'الإثنين',
            tuesday: 'الثلاثاء',
            wednesday: 'الأربعاء',
            thursday: 'الخميس'
        };

        var days = (selected.data('days') || '').toString().split(',');

        var translatedDays = days.map(function (day) {
            return daysNames[day] || day;
        }).join(' - ');

        var available = selected.data('available');


        $('#detailName').text(selected.data('name'));
        $('#detailTarget').text(selected.data('target'));
        $('#detailDays').text(translatedDays);
        $('#detailDuration').text(selected.data('duration'));
        $('#detailDate').text(selected.data('date'));
        $('#detailTotal').text(selected.data('total'));
        $('#detailDescription').text(selected.data('description') || 'لا يوجد وصف');

        $('#detailAvailable').text(available + ' مقعد');

        if (available <= 0) {
            $('#detailAvailable')
                .text('اكتمل العدد')
                .removeClass('text-success')
                .addClass('text-danger');
        } else {
            $('#detailAvailable')
                .removeClass('text-danger')
                .addClass('text-success');
        }
        $('#courseDetails').slideDown();
    }

    $('#course_id').on('change', showCourseDetails);

    // Restore selected course after validation error
    showCourseDetails();

});

</script>
@endsection