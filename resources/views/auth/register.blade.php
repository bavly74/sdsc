@extends('layouts.master')

@section('title', 'Add Student Transformation')
@section('css') 

<style>
    .student-registration-form {
        max-width: 1100px;
        margin: 0 auto;
    }

    .form-section {
        background: #fff;
        border: 1px solid #e5e5e5;
        border-radius: 6px;
        padding: 30px;
        margin-bottom: 30px;
        box-shadow: 0 2px 10px rgba(0, 0, 0, 0.04);
    }

    .form-section-title {
        border-bottom: 1px solid #eee;
        margin-bottom: 25px;
        padding-bottom: 15px;
    }

    .form-section-title h4 {
        margin: 0;
        font-size: 20px;
        font-weight: 600;
    }

    .form-section-title h4 i {
        margin-left: 8px;
    }

    .form-note {
        margin: 8px 0 0;
        color: #777;
        font-size: 13px;
    }

    .student-registration-form label {
        display: block;
        font-weight: 600;
        margin-bottom: 8px;
    }

    .student-registration-form .form-control {
        min-height: 45px;
        border-radius: 4px;
    }

    .student-registration-form textarea.form-control {
        height: auto;
        padding-top: 12px;
    }

    .required {
        color: #e3342f;
    }

    .mb-25 {
        margin-bottom: 25px;
    }

    .mt-30 {
        margin-top: 30px;
    }

    .disability-options {
        display: grid;
        grid-template-columns: repeat(4, 1fr);
        gap: 12px;
        margin-top: 10px;
    }

    .disability-option {
        display: flex !important;
        align-items: center;
        gap: 8px;
        padding: 12px 15px;
        border: 1px solid #e5e5e5;
        border-radius: 5px;
        cursor: pointer;
        margin: 0 !important;
        font-weight: normal !important;
        transition: 0.2s;
    }

    .disability-option:hover {
        border-color: #2f6b9a;
        background: #f8fbfd;
    }

    .disability-option input {
        margin: 0;
    }

    .file-upload-box {
        height: 100%;
        padding: 20px;
        border: 1px dashed #ccc;
        border-radius: 5px;
        background: #fafafa;
    }

    .file-upload-box small {
        display: block;
        margin-top: 8px;
        color: #888;
    }

    .file-upload-box .form-control {
        height: auto;
        padding: 10px;
    }

    .text-danger {
        display: block;
        margin-top: 6px;
        font-size: 13px;
    }

    .submit-btn {
        padding: 12px 40px;
        font-size: 16px;
        border-radius: 4px;
    }

    .disability-details .options-group {
        display: flex;
        justify-content: flex-end;
        align-items: center;
        flex-wrap: wrap;
        gap: 15px;
    }

    .disability-details .options-group label {
        display: inline-flex;
        align-items: center;
        gap: 5px;
        margin: 0;
        cursor: pointer;
        white-space: nowrap;
    }

    .disability-details .options-group input {
        margin: 0;
    }

    .declaration-label {
        display: inline-flex;
        align-items: center;
        gap: 8px;
        cursor: pointer;
        font-weight: 600;
        line-height: 1.8;
    }

    .declaration-label input {
        width: 18px;
        height: 18px;
        flex-shrink: 0;
        cursor: pointer;
    }

    @media (max-width: 991px) {
        .disability-options {
            grid-template-columns: repeat(2, 1fr);
        }
    }

    @media (max-width: 575px) {
        .form-section {
            padding: 20px 15px;
        }

        .disability-options {
            grid-template-columns: 1fr;
        }
    }
</style>
@endsection
@section('content')

<!-- Breadcrumbs -->
<div class="rs-breadcrumbs bg7 breadcrumbs-overlay">
    <div class="breadcrumbs-inner">
        <div class="container">
            <div class="row">
                <div class="col-md-12 text-center">
                    <h1 class="page-title">استمارة تسجيل بالمركز</h1>

                    <ul>
                        <li>
                            <a class="active" href="{{ route('homePage') }}">
                                @lang('lang.home')
                            </a>
                        </li>
                        <li>استمارة تسجيل بالمركز</li>
                    </ul>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Student Registration Form -->
<div class="rs-contact sec-spacer">
    <div class="container">

        <div class="sec-title text-center mb-50">
            <h2>بيانات الطالب</h2>
            <p>
                برجاء إدخال البيانات التالية وإرفاق المستندات المطلوبة
            </p>
        </div>

        @if ($errors->any())
            <div class="alert alert-danger">
                <ul class="mb-0">
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        @if(session('success'))
            <div class="alert alert-success">
                {{session('success')}}
            </div>

        @endif


        <form
            action="{{ route('user.register') }}"
            method="POST"
            enctype="multipart/form-data"
            class="student-registration-form"
        >
            @csrf

            <!-- ================= Student Data ================= -->
            <div class="form-section">

                <div class="form-section-title">
                    <h4>
                        <i class="fa fa-user"></i>
                        البيانات الأساسية
                    </h4>
                </div>

                <div class="row">

                    <!-- Name -->
                    <div class="col-md-6 mb-25">
                        <label>
                            الاسم بالكامل
                            <span class="required">*</span>
                        </label>

                        <input
                            type="text"
                            name="name"
                            class="form-control"
                            value="{{ old('name') }}"
                            placeholder="أدخل الاسم بالكامل"
                            required
                        />

                        @error('name')
                            <span class="text-danger">{{ $message }}</span>
                        @enderror
                    </div>

                    <!-- birth_date -->
                    <div class="col-md-6 mb-25">
                        <label>
                            تاريخ الميلاد
                            <span class="required">*</span>
                        </label>

                        <input
                            type="date"
                            name="birth_date"
                            class="form-control"
                            value="{{ old('birth_date') }}"
                            required
                        />

                        @error('birth_date')
                            <span class="text-danger">{{ $message }}</span>
                        @enderror
                    </div>

                                        <!-- National ID -->
                    <div class="col-md-6 mb-25">
                        <label>
                            الرقم القومي
                            <span class="required">*</span>
                        </label>

                        <input
                            type="text"
                            name="national_id"
                            class="form-control"
                            value="{{ old('national_id') }}"
                            placeholder="أدخل الرقم القومي"
                            maxlength="14"
                            minlength="14"
                            inputmode="numeric"
                            required
                        />

                        @error('national_id')
                            <span class="text-danger">{{ $message }}</span>
                        @enderror
                    </div>


                    <!-- Email -->
                    <div class="col-md-6 mb-25">
                        <label>
                            البريد الإلكتروني
                            <span class="required">*</span>
                        </label>

                        <input
                            type="email"
                            name="email"
                            class="form-control"
                            value="{{ old('email') }}"
                            placeholder="example@email.com"
                            required
                        />

                        @error('email')
                            <span class="text-danger">{{ $message }}</span>
                        @enderror
                    </div>

                    <!-- Gender -->
                    <div class="col-md-6 mb-25">
                        <label>
                            النوع
                            <span class="required">*</span>
                        </label>

                        <select name="gender" class="form-control" required>
                            <option value="">اختر النوع</option>

                            <option value="male"
                                {{ old('gender') == 'male' ? 'selected' : '' }}>
                                ذكر
                            </option>

                            <option value="female"
                                {{ old('gender') == 'female' ? 'selected' : '' }}>
                                أنثى
                            </option>
                        </select>

                        @error('gender')
                            <span class="text-danger">{{ $message }}</span>
                        @enderror
                    </div>
                    
                    <!-- Phone -->
                    <div class="col-md-6 mb-25">
                        <label>
                            رقم الهاتف
                            <span class="required">*</span>
                        </label>

                        <input
                            type="text"
                            name="phone"
                            class="form-control"
                            value="{{ old('phone') }}"
                            placeholder="01xxxxxxxxx"
                            maxlength="11"
                            minlength="11"
                            inputmode="numeric"
                            required
                        />

                        @error('phone')
                            <span class="text-danger">{{ $message }}</span>
                        @enderror
                    </div>

                    

                    <!-- Faculty -->
                    <div class="col-md-6 mb-25">
                        <label>
                            الكلية
                            <span class="required">*</span>
                        </label>

                        <select name="faculty_id" class="form-control" required>
                            <option value="">اختر الكلية</option>

                            @foreach($faculties as $faculty)
                                <option
                                    value="{{ $faculty->id }}"
                                    {{ old('faculty_id') == $faculty->id ? 'selected' : '' }}
                                >
                                    {{ $faculty->name_ar }}
                                </option>
                            @endforeach
                        </select>

                        @error('faculty_id')
                            <span class="text-danger">{{ $message }}</span>
                        @enderror
                    </div>

                    <!-- Department -->

                    <div class="col-md-6 mb-25">
                        <label>
                            القسم
                            <span class="required">*</span>
                        </label>

                        <select name="department_id" id="department_id"
                                class="form-control" required disabled>

                            <option value="">اختر القسم</option>

                        </select>

                        @error('department_id')
                            <span class="text-danger">{{ $message }}</span>
                        @enderror
                    </div>

                    <!-- Level -->
                    <div class="col-md-6 mb-25">
                        <label>
                            الفرقة / المستوى
                            <span class="required">*</span>
                        </label>

                        <input
                            type="text"
                            name="level"
                            class="form-control"
                            value="{{ old('level') }}"
                            placeholder="مثال: الفرقة الأولى"
                            required
                        />

                        @error('level')
                            <span class="text-danger">{{ $message }}</span>
                        @enderror
                    </div>

                    <!-- university_code -->
                    <div class="col-md-6 mb-25">
                        <label>
                            الكود الجامعي
                            <span class="required">*</span>
                        </label>

                        <input
                            type="text"
                            name="university_code"
                            class="form-control"
                            value="{{ old('university_code') }}"
                            required
                        />

                        @error('university_code')
                            <span class="text-danger">{{ $message }}</span>
                        @enderror
                    </div>

                    <!-- high_school_type -->
                    <div class="col-md-6 mb-25">
                        <label>
                            نوع شهادة الثانوية العامة
                            <span class="required">*</span>
                        </label>

                        <input
                            type="text"
                            name="high_school_type"
                            class="form-control"
                            value="{{ old('high_school_type') }}"
                            required
                        />

                        @error('high_school_type')
                            <span class="text-danger">{{ $message }}</span>
                        @enderror
                    </div>


                    <!-- High School Degree -->
                    <div class="col-md-6 mb-25">
                        <label>
                            مجموع الثانوية العامة
                            <span class="required">*</span>
                        </label>

                        <input
                            type="number"
                            name="high_school_degree"
                            class="form-control"
                            value="{{ old('high_school_degree') }}"
                            placeholder="أدخل مجموع الثانوية العامة"
                            step="0.01"
                            required
                        />

                        @error('high_school_degree')
                            <span class="text-danger">{{ $message }}</span>
                        @enderror
                    </div>

                    <!-- Parent Phone -->
                    <div class="col-md-6 mb-25">
                        <label>
                            رقم هاتف ولي الأمر
                            <span class="required">*</span>
                        </label>

                        <input
                            type="text"
                            name="parent_phone"
                            class="form-control"
                            value="{{ old('parent_phone') }}"
                            placeholder="01xxxxxxxxx"
                            maxlength="11"
                            minlength="11"
                            inputmode="numeric"
                            required
                        />

                        @error('parent_phone')
                            <span class="text-danger">{{ $message }}</span>
                        @enderror
                    </div>

                </div>
            </div>


            <!-- ================= Disability Data ================= -->
            <div class="form-section">

                <div class="form-section-title">
                    <h4>
                        <i class="fa fa-wheelchair"></i>
                        بيانات الإعاقة
                    </h4>
                </div>

                <div class="row">

                    <div class="col-md-12 mb-25">

                        <label>
                            نوع الإعاقة
                            <span class="required">*</span>
                        </label>

                        <div class="disability-options">

                            @php
                                $disabilities = [
                                    'حركية',
                                    'سمعية',
                                    'بصرية',
                                    'ذهنية',
                                    'امراض دم',
                                    'اعاقات متعددة',
                                    'صعوبات تعلم',
                                    'نفسية',
                                    'امراض مزمنة',
                                    'امراض قلب',
                                    'امراض مناعة',
                                    'توحد',
                                    'ADHD',
                                    'اورام',
                                    'اخري'
                                ];
                            @endphp

                            @foreach($disabilities as $disability)

                                <label class="disability-option">
                                    <span>{{ $disability }}</span>

                                    <input
                                        type="checkbox"
                                        name="disability_type[]"
                                        value="{{ $disability }}"
                                        {{ in_array($disability, old('disability_type', [])) ? 'checked' : '' }}
                                    >

                                </label>

                            @endforeach

                        </div>

                        @error('disability_type')
                            <span class="text-danger">{{ $message }}</span>
                        @enderror

                    </div>

                    {{-- الإعاقة الحركية --}}
                    <div class="col-md-12 mb-25 disability-details" id="mobility-details" style="display:none">

                        <div class="row">

                            <div class="col-md-12 mb-25">
                                <label>هل تستخدم كرسي متحرك؟</label>

                                <div class="options-group">
                                    <label><input type="radio" name="use_wheelchair" value="1"> نعم</label>
                                    <label><input type="radio" name="use_wheelchair" value="0"> لا</label>

                                </div>

                            </div>
                            <div class="col-md-12 mb-25" id="wheelchair-type" style="display:none">
                                <label>ما نوع الكرسي المتحرك؟</label>

                                <div class="options-group">
                                    <label>
                                        <input type="radio" name="wheelchair_type" value="كهربائي">
                                        كهربائي
                                    </label>

                                    <label>
                                        <input type="radio" name="wheelchair_type" value="عادي">
                                        عادي
                                    </label>
                                </div>
                            </div>

                            <div class="col-md-12 mb-25">
                                <label>هل تستخدم جهاز تعويضي للاعاقة الحركية ؟</label>

                                <div class="options-group">
                                    <label><input type="checkbox" name="use_device[]" value="عكاز"> عكاز</label>
                                    <label><input type="checkbox" name="use_device[]" value="طرف صناعي"> طرف صناعي</label>
                                    <label><input type="checkbox" name="use_device[]" value="أخرى"> أخرى</label>
                                </div>
                            </div>

                        </div>
                    </div>


                    {{-- الإعاقة السمعية --}}
                    <div class="col-md-12 mb-25 disability-details" id="hearing-details" style="display:none">

                        <div class="row">

                            <div class="col-md-12 mb-25">
                                <label>هل تستخدم جهاز تعويضي للاعاقة السمعية ؟</label>

                                <div class="options-group">
                                    <label><input type="radio" name="use_device[]" value="سماعة"> سماعة</label>
                                    <label><input type="radio" name="use_device[]" value="أخرى"> أخرى</label>
                                </div>
                            </div>

                        </div>
                    </div>


                    {{-- الإعاقة البصرية --}}
                    <div class="col-md-12 mb-25 disability-details" id="vision-details" style="display:none">

                        <div class="row">

                            <div class="col-md-12 mb-25">
                                <label>هل تستخدم عصا بيضاء؟</label>

                                <div class="options-group">
                                    <label><input type="radio" name="use_white_stick" value="1"> نعم</label>
                                    <label><input type="radio" name="use_white_stick" value="0"> لا</label>
                                </div>
                            </div>

                        </div>
                    </div>


                    <!-- Disability Description -->
                    <div class="col-md-12 mb-25">

                        <label>
                            وصف الحالة
                        </label>

                        <textarea
                            name="disability_description"
                            class="form-control"
                            rows="4"
                            placeholder="يرجى كتابة وصف مختصر للحالة"
                        >{{ old('disability_description') }}</textarea>

                        @error('disability_description')
                            <span class="text-danger">{{ $message }}</span>
                        @enderror

                    </div>


                    <!-- Required Services -->
                    <div class="col-md-12 mb-25">

                        <label>
                            الخدمات المطلوبة
                        </label>

                        <textarea
                            name="availability_services"
                            class="form-control"
                            rows="4"
                            placeholder="اذكر الخدمات التي يحتاجها الطالب"
                        >{{ old('availability_services') }}</textarea>

                        @error('availability_services')
                            <span class="text-danger">{{ $message }}</span>
                        @enderror

                    </div>

                </div>
            </div>


            <!-- ================= Attachments ================= -->
            <div class="form-section">

                <div class="form-section-title">
                    <h4>
                        <i class="fa fa-paperclip"></i>
                        المستندات المطلوبة
                    </h4>

                    <p class="form-note">
                        يرجى رفع المستندات المطلوبة بصيغة JPG أو PNG أو PDF
                    </p>
                </div>

                <div class="row">

                    <!-- National ID -->
                    <div class="col-md-4 mb-25">

                        <div class="file-upload-box">

                            <label>
                                صورة البطاقة الشخصية
                                <span class="required">*</span>
                            </label>

                            <input
                                type="file"
                                name="national_id_image"
                                class="form-control"
                                accept=".jpg,.jpeg,.png,.pdf"
                                required
                            />

                            <small>
                                JPG, PNG, PDF — الحد الأقصى 5 MB
                            </small>

                            @error('national_id_image')
                                <span class="text-danger">{{ $message }}</span>
                            @enderror

                        </div>

                    </div>


                    <!-- service_image -->
                    <div class="col-md-4 mb-25">

                        <div class="file-upload-box">

                            <label>
                                بطاقة الخدمات المتكاملة (سارية)
                            </label>

                            <input
                                type="file"
                                name="service_image"
                                class="form-control"
                                accept=".jpg,.jpeg,.png,.pdf"
                                
                            />

                            <small>
                                JPG, PNG, PDF — الحد الأقصى 5 MB
                            </small>

                            @error('service_image')
                                <span class="text-danger">{{ $message }}</span>
                            @enderror

                        </div>

                    </div>


                    <!-- Medical Report -->
                    <div class="col-md-4 mb-25">

                        <div class="file-upload-box">

                            <label>
                                التقرير الطبي
                                <span class="required">*</span>
                            </label>

                            <input
                                type="file"
                                name="medical_report_image"
                                class="form-control"
                                accept=".jpg,.jpeg,.png,.pdf"
                                required
                            />

                            <small>
                                JPG, PNG, PDF — الحد الأقصى 5 MB
                            </small>

                            @error('medical_report_image')
                                <span class="text-danger">{{ $message }}</span>
                            @enderror

                        </div>

                    </div>

                    <!-- psychological_report_image Report -->
                    <div class="col-md-4 mb-25">

                        <div class="file-upload-box">

                            <label>
                              تقرير نفسى (إن وجد)
                               
                            </label>

                            <input
                                type="file"
                                name="psychological_report_image"
                                class="form-control"
                                accept=".jpg,.jpeg,.png,.pdf"
                                
                            />

                            <small>
                                JPG, PNG, PDF — الحد الأقصى 5 MB
                            </small>

                            @error('psychological_report_image')
                                <span class="text-danger">{{ $message }}</span>
                            @enderror

                        </div>

                    </div>

                    <!-- iq_test_image Report -->
                    <div class="col-md-4 mb-25">

                        <div class="file-upload-box">

                            <label>
                                اختبار ذكاء (إن وجد)
                            </label>

                            <input
                                type="file"
                                name="iq_test_image"
                                class="form-control"
                                accept=".jpg,.jpeg,.png,.pdf"
                            />

                            <small>
                                JPG, PNG, PDF — الحد الأقصى 5 MB
                            </small>

                            @error('iq_test_image')
                                <span class="text-danger">{{ $message }}</span>
                            @enderror

                        </div>

                    </div>

                </div>
            </div>

            {{-- Declaration --}}
            <div class="col-md-12 mt-30 mb-20 text-center">

                <label class="declaration-label">
                     أقر بصحة جميع البيانات والمستندات المقدمة،
                    وأتحمل المسؤولية القانونية في حالة ثبوت غير ذلك
                    <input
                        type="checkbox"
                        name="declaration"
                        value="1"
                        required
                        {{ old('declaration') ? 'checked' : '' }}
                    >

                   
                </label>

                @error('declaration')
                    <span class="text-danger d-block">{{ $message }}</span>
                @enderror

            </div>

            <!-- Submit -->
            <div class="text-center mt-30">

                <button
                    type="submit"
                    class="btn btn-primary submit-btn"
                >
                    <i class="fa fa-check"></i>
                    تسجيل 
                </button>

            </div>

        </form>

    </div>
</div>

@endsection

@section('js')
<script>
$(document).ready(function () {

    $('select[name="faculty_id"]').on('change', function () {

        let facultyId = $(this).val();

        let departmentSelect = $('#department_id');

        departmentSelect.html('<option value="">جاري تحميل الأقسام...</option>');
        departmentSelect.prop('disabled', true);

        if (!facultyId) {
            departmentSelect.html('<option value="">اختر القسم</option>');
            return;
        }

        $.ajax({
            url: "{{ route('get.departments', ':id') }}".replace(':id', facultyId),
            type: "GET",

            success: function (departments) {

                departmentSelect.html('<option value="">اختر القسم</option>');

                $.each(departments, function (key, department) {
                    departmentSelect.append(
                        `<option value="${department.id}">
                            ${department.name_arabic}
                        </option>`
                    );
                });

                departmentSelect.prop('disabled', false);
            },

            error: function () {
                departmentSelect.html('<option value="">حدث خطأ أثناء تحميل الأقسام</option>');
            }
        });

    });

});

$(document).ready(function () {

    function toggleDisabilityDetails() {

        let selected = $('input[name="disability_type[]"]:checked')
            .map(function () {
                return $(this).val();
            }).get();

        let mobility = selected.includes('حركية');
        let hearing = selected.includes('سمعية');
        let vision = selected.includes('بصرية');

        $('#mobility-details').toggle(mobility);
        $('#hearing-details').toggle(hearing);
        $('#vision-details').toggle(vision);

        if (!mobility) {
            $('#mobility-details input').prop('checked', false);
        }

        if (!hearing && !mobility) {
            $('#hearing-details input').prop('checked', false);
        }

        if (!vision) {
            $('#vision-details input').prop('checked', false);
        }
    }

    $('input[name="disability_type[]"]').on('change', toggleDisabilityDetails);

    toggleDisabilityDetails();
});


$('input[name="use_wheelchair"]').on('change', function () {

    if ($(this).val() === '1') {
        $('#wheelchair-type').slideDown();
    } else {
        $('#wheelchair-type').slideUp();

        $('input[name="wheelchair_type"]').prop('checked', false);
    }

});
</script>
@endsection