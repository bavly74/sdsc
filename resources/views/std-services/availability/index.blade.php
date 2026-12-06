@extends('layouts.master')

@section('title', 'خدمات الإتاحة')

@section('content')

<div class="rs-breadcrumbs bg7 breadcrumbs-overlay">
    <div class="breadcrumbs-inner">
        <div class="container">
            <div class="row">
                <div class="col-md-12 text-center">
                    <h1 class="page-title">خدمات الإتاحة</h1>
                    <ul>
                        <li>
                            <a class="active" href="{{ route('homePage') }}">
                                @lang('lang.home')
                            </a>
                        </li>
                        <li>خدمات الإتاحة</li>
                    </ul>
                </div>
            </div>
        </div>
    </div>
</div>

<div class="container" style="padding: 40px 0;">

    @if(!$activeBatch)
        <div class="alert alert-info text-center">
            لا توجد إتاحة متاحة للتسجيل في الوقت الحالي.
        </div>
    @else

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

        <div class="panel panel-default">
            <div class="panel-heading">
                <h3>{{ $activeBatch->title }}</h3>
            </div>

            <div class="panel-body">

                <form action="{{ route('student-services.availability-service.store') }}"
                      method="POST"
                      dir="rtl"
                      >

                    @csrf

                    {{-- Current Availability --}}
                    <div class="form-group">
                        <label>اختر نوع الإتاحة المطلوبة <span class="text-danger">*</span></label>

                        <select name="availability_id" class="form-control" required>
                            <option value="">اختر الإتاحة</option>

                            @foreach($activeBatch->availabilities as $availability)
                                <option value="{{ $availability->id }}"
                                    {{ old('availability_id') == $availability->id ? 'selected' : '' }}>
                                    {{ $availability->name }}
                                </option>
                            @endforeach
                        </select>

                        <x-has-error error="availability_id" />
                    </div>

                    {{-- Day --}}
                    <div class="form-group">
                        <label>اليوم المناسب <span class="text-danger">*</span></label>

                        <select name="day" class="form-control" required>
                            <option value="">اختر اليوم</option>

                            @foreach(['Sunday' => 'الأحد', 'Monday' => 'الإثنين', 'Tuesday' => 'الثلاثاء', 'Wednesday' => 'الأربعاء', 'Thursday' => 'الخميس'] as $value => $label)
                                <option value="{{ $value }}"
                                    {{ old('day') == $value ? 'selected' : '' }}>
                                    {{ $label }}
                                </option>
                            @endforeach
                        </select>

                        <x-has-error error="day" />
                    </div>

                    {{-- Time --}}
                    <div class="form-group">
                        <label>الوقت المناسب <span class="text-danger">*</span></label>

                        <select name="time" class="form-control" required>
                            <option value="">اختر</option>
                            <option value="9am">9am</option>
                            <option value="10am">10am</option>
                            <option value="11am">11am</option>
                            <option value="12pm">12pm</option>
                            <option value="1pm">1pm</option>
                            <option value="2pm">2pm</option>
                            <option value="3pm">3pm</option>
                            <option value="4pm">4pm</option>
                        </select>

                        <x-has-error error="time" />
                    </div>

                    <hr>

                    {{-- Had Availability Before --}}
                    <div class="form-group">
                        <label>هل سبق لك الحصول على خدمة إتاحة من قبل؟ <span class="text-danger">*</span></label>

                        <div>
                            <label class="radio-inline">
                                <input type="radio"
                                       name="had_availability_before"
                                       value="1"
                                       {{ old('had_availability_before') == '1' ? 'checked' : '' }}
                                       required>
                                نعم
                            </label>

                            <label class="radio-inline">
                                <input type="radio"
                                       name="had_availability_before"
                                       value="0"
                                       {{ old('had_availability_before') == '0' ? 'checked' : '' }}>
                                لا
                            </label>
                        </div>

                        <x-has-error error="had_availability_before" />
                    </div>

                    {{-- Previous Availability Details --}}
                    <div id="previousAvailabilitySection"
                         style="{{ old('had_availability_before') == '1' ? '' : 'display:none;' }}">

                        <hr>

                        <h4>بيانات الإتاحة السابقة</h4>

                        {{-- Previous Availability --}}
                        <div class="form-group">
                            <label>نوع الإتاحة السابقة</label>

                            <select name="prev_availability_id" class="form-control">
                                <option value="">اختر الإتاحة السابقة</option>

                                @foreach($availabilities as $availability)
                                    <option value="{{ $availability->id }}"
                                        {{ old('prev_availability_id') == $availability->id ? 'selected' : '' }}>
                                        {{ $availability->name }}
                                    </option>
                                @endforeach
                            </select>

                            <x-has-error error="prev_availability_id" />
                        </div>

                        {{-- Previous Day --}}
                        <div class="form-group">
                            <label>متى حصلت عليها ؟</label>

                            <select name="prev_day" class="form-control">
                                <option value="">اختر اليوم</option>

                                <select name="prev_day" class="form-control" >
                                    <option value="خلال الفصل الدراسى الحالى">خلال الفصل الدراسى الحالى</option>
                                    <option value="خلال العام الجامعى الحالى">خلال العام الجامعى الحالى</option>
                                    <option value="خلال العام الجامعى السابق">خلال العام الجامعى السابق</option>
                                    <option value="منذ اكثر من عام">منذ اكثر من عام</option>
                                    <option value="اخري">اخري</option>
                                </select>
                            </select>

                            <x-has-error error="prev_day" />
                        </div>

                        {{-- Organization --}}
                        <div class="form-group">
                            <label>الجهة التي حصلت من خلالها على الإتاحة</label>

                            <input type="text"
                                   name="organization"
                                   class="form-control"
                                   value="{{ old('organization') }}">

                            <x-has-error error="organization" />
                        </div>

                        {{-- Was Useful --}}
                        <div class="form-group">
                            <label>هل كانت خدمة الإتاحة السابقة مفيدة لك؟</label>

                            <div>
                                <label class="radio-inline">
                                    <input type="radio"
                                           name="was_useful"
                                           value="1"
                                           {{ old('was_useful') == '1' ? 'checked' : '' }}>
                                    نعم
                                </label>

                                <label class="radio-inline">
                                    <input type="radio"
                                           name="was_useful"
                                           value="0"
                                           {{ old('was_useful') == '0' ? 'checked' : '' }}>
                                    لا
                                </label>
                            </div>

                            <x-has-error error="was_useful" />
                        </div>

                        {{-- Comments --}}
                        <div class="form-group">
                            <label>ملاحظات أو تعليقات</label>

                            <textarea name="comments"
                                      class="form-control"
                                      rows="4">{{ old('comments') }}</textarea>

                            <x-has-error error="comments" />
                        </div>

                    </div>

                    <hr>

                    <button type="submit" class="btn btn-primary">
                        إرسال الطلب
                        <i class="fa fa-arrow-circle-left"></i>
                    </button>

                </form>

            </div>
        </div>

    @endif

</div>

@endsection

@section('js')
<script>
    $(document).ready(function () {

        $('input[name="had_availability_before"]').on('change', function () {

            if ($(this).val() == '1') {
                $('#previousAvailabilitySection').slideDown();
            } else {
                $('#previousAvailabilitySection').slideUp();
            }

        });

    });
</script>
@endsection

