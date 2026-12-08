
@extends('layouts.master')

@section('title', 'خدمات الاجهزة التعويضية')

@section('content')

<div class="rs-breadcrumbs bg7 breadcrumbs-overlay">
    <div class="breadcrumbs-inner">
        <div class="container">
            <div class="row">
                <div class="col-md-12 text-center">
                    <h1 class="page-title">خدمات الاجهزة التعويضية</h1>
                    <ul>
                        <li>
                            <a class="active" href="{{ route('homePage') }}">
                                @lang('lang.home')
                            </a>
                        </li>
                        <li>خدمات الاجهزة التعويضية</li>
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

    @if($devices->isEmpty())

        <div class="alert alert-info text-center">
            لا توجد اجهزة متاحة للتسجيل في الوقت الحالي.
        </div>

    @else

        <div class="panel panel-default">
            <div class="panel-heading text-center">
                <h3>استمارة طلب جهاز تعويضي</h3>
            </div>

            <div class="panel-body">

                <form action="{{ route('student-services.devices.store') }}"
                      method="POST"
                      enctype="multipart/form-data"
                      dir="rtl">

                    @csrf

                    {{-- Device --}}
                    <div class="form-group">
                        <label for="device_id">
                            اختيار الجهاز <span class="text-danger">*</span>
                        </label>

                        <select name="device_id"
                                id="device_id"
                                class="form-control"
                                required>

                            <option value="">-- اختر الجهاز --</option>

                            @foreach($devices as $device)
                                <option value="{{ $device->id }}"
                                    {{ old('device_id') == $device->id ? 'selected' : '' }}>
                                    {{ $device->name }}
                                </option>
                            @endforeach

                        </select>

                        @error('device_id')
                            <span class="text-danger">{{ $message }}</span>
                        @enderror
                    </div>

                    {{-- Reason --}}
                    <div class="form-group">
                        <label for="reason">
                            سبب طلب الجهاز <span class="text-danger">*</span>
                        </label>

                        <textarea name="reason"
                                  id="reason"
                                  class="form-control"
                                  rows="4"
                                  maxlength="255"
                                  required
                                  placeholder="يرجى توضيح سبب طلب الجهاز">{{ old('reason') }}</textarea>

                        @error('reason')
                            <span class="text-danger">{{ $message }}</span>
                        @enderror
                    </div>

                    {{-- Used Before --}}
                    <div class="form-group">
                        <label>
                            هل سبق لك استخدام هذا الجهاز؟
                            <span class="text-danger">*</span>
                        </label>

                        <div>
                            <label class="radio-inline">
                                <input type="radio"
                                       name="used_before"
                                       value="1"
                                       {{ old('used_before') === '1' ? 'checked' : '' }}
                                       required>
                                نعم
                            </label>

                            <label class="radio-inline">
                                <input type="radio"
                                       name="used_before"
                                       value="0"
                                       {{ old('used_before') === '0' ? 'checked' : '' }}
                                       required>
                                لا
                            </label>
                        </div>

                        @error('used_before')
                            <span class="text-danger">{{ $message }}</span>
                        @enderror
                    </div>

                    {{-- Medical Report --}}
                    <div class="form-group">
                        <label for="medical_report_file">
                            التقرير الطبي (اختياري)
                        </label>

                        <input type="file"
                               name="medical_report_file"
                               id="medical_report_file"
                               class="form-control"
                               accept=".pdf,.jpg,.jpeg,.png">

                        <small class="text-muted">
                            الملفات المسموح بها: PDF, JPG, JPEG, PNG — الحد الأقصى 5 MB
                        </small>

                        @error('medical_report_file')
                            <span class="text-danger">{{ $message }}</span>
                        @enderror
                    </div>

                    {{-- Specialist File --}}
                    <div class="form-group">
                        <label for="specialist_file">
                            تقرير الأخصائي (اختياري)
                        </label>

                        <input type="file"
                               name="specialist_file"
                               id="specialist_file"
                               class="form-control"
                               accept=".pdf,.jpg,.jpeg,.png">

                        <small class="text-muted">
                            الملفات المسموح بها: PDF, JPG, JPEG, PNG — الحد الأقصى 5 MB
                        </small>

                        @error('specialist_file')
                            <span class="text-danger">{{ $message }}</span>
                        @enderror
                    </div>

                    <hr>

                    <div class="text-center">
                        <button type="submit" class="btn btn-primary btn-lg">
                            تسجيل الطلب
                        </button>
                    </div>

                </form>

            </div>
        </div>

    @endif

</div>

@endsection
