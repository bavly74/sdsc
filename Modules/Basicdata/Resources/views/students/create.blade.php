@extends('basicdata::layouts.master')
@section('title' , 'Add Student Transformation')

@section('content')

<div class="wrap-content container" id="container" dir="rtl">

    <section id="page-title" class="padding-top-15 padding-bottom-15">
        <div class="row">
            <div class="col-sm-8">
                <h1 class="mainTitle" style="font-weight:700;">إضافة طالب</h1>
                <br>
                <ul class="breadcrumbs">
                    <li><a href="#"><span>You Are Here</span></a></li>
                    <li><a href="{{ route('dashboard') }}"><span>Dashboard</span></a></li>
                    <li><span>إضافة طالب</span></li>
                </ul>
            </div>
        </div>
    </section>

    @if ($errors->any())
        <div class="alert alert-danger">
            <ul class="mb-0">
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <div class="container-fluid container-fullw">
        <div class="row">
            <div class="col-md-12">

                <div class="box-register" style="direction:rtl">

                    <form action="{{ route('students.store') }}"
                          method="POST"
                          enctype="multipart/form-data">

                        @csrf

                        {{-- ================= Student Data ================= --}}

                        <fieldset class="p-4 mx-auto w-full">

                            <legend>البيانات الأساسية</legend>

                            <div class="row">

                                <div class="col-md-6 form-group">
                                    <label>اسم الطالب <span class="text-danger">*</span></label>
                                    <input type="text" name="name" class="form-control"
                                           value="{{ old('name') }}" required>
                                    <x-has-error error="name"/>
                                </div>

                                <div class="col-md-6 form-group">
                                    <label>تاريخ الميلاد <span class="text-danger">*</span></label>
                                    <input type="date" name="birth_date" class="form-control"
                                           value="{{ old('birth_date') }}" required>
                                    <x-has-error error="birth_date"/>
                                </div>
                            </div>

                            <div class="row">
                                <div class="col-md-6 form-group">
                                    <label>الرقم القومي <span class="text-danger">*</span></label>
                                    <input type="text" name="national_id" class="form-control"
                                           value="{{ old('national_id') }}"
                                           maxlength="14" minlength="14"
                                           inputmode="numeric" required>
                                    <x-has-error error="national_id"/>
                                </div>

                                <div class="col-md-6 form-group">
                                    <label>النوع <span class="text-danger">*</span></label>
                                    <select name="gender" class="form-control" required>
                                        <option value="">اختر النوع</option>
                                        <option value="male" {{ old('gender') == 'male' ? 'selected' : '' }}>ذكر</option>
                                        <option value="female" {{ old('gender') == 'female' ? 'selected' : '' }}>أنثى</option>
                                    </select>
                                    <x-has-error error="gender"/>
                                </div>
                            </div>

                            <div class="row">
                                <div class="col-md-6 form-group">
                                    <label>رقم الهاتف <span class="text-danger">*</span></label>
                                    <input type="text" name="phone" class="form-control"
                                           value="{{ old('phone') }}" required>
                                    <x-has-error error="phone"/>
                                </div>

                                <div class="col-md-6 form-group">
                                    <label>البريد الإلكتروني</label>
                                    <input type="email" name="email" class="form-control"
                                           value="{{ old('email') }}">
                                    <x-has-error error="email"/>
                                </div>
                            </div>

                            <div class="row">

                                <div class="col-md-6 form-group">
                                    <label>الكلية <span class="text-danger">*</span></label>
                                    <select name="faculty_id" id="faculty_id"
                                            class="form-control" required>
                                        <option value="">اختر الكلية</option>
                                        @foreach($faculties as $faculty)
                                            <option value="{{ $faculty->id }}"
                                                {{ old('faculty_id') == $faculty->id ? 'selected' : '' }}>
                                                {{ $faculty->name_ar }}
                                            </option>
                                        @endforeach
                                    </select>
                                    <x-has-error error="faculty_id"/>
                                </div>

                                <div class="col-md-6 form-group">
                                    <label>القسم <span class="text-danger">*</span></label>
                                    <select name="department_id" id="department_id"
                                            class="form-control" required disabled>
                                        <option value="">اختر القسم</option>
                                    </select>
                                    <x-has-error error="department_id"/>
                                </div>
                            </div>

                            <div class="row">
                                <div class="col-md-6 form-group">
                                    <label>الفرقة / المستوى <span class="text-danger">*</span></label>
                                    <input type="text" name="level" class="form-control"
                                           value="{{ old('level') }}" required>
                                    <x-has-error error="level"/>
                                </div>

                                <div class="col-md-6 form-group">
                                    <label>الكود الجامعي</label>
                                    <input type="text" name="university_code" class="form-control"
                                           value="{{ old('university_code') }}">
                                    <x-has-error error="university_code"/>
                                </div>
                            </div>

                            <div class="row">
                                <div class="col-md-6 form-group">
                                    <label>نوع شهادة الثانوية العامة</label>
                                    <input type="text" name="high_school_type" class="form-control"
                                           value="{{ old('high_school_type') }}">
                                    <x-has-error error="high_school_type"/>
                                </div>

                                <div class="col-md-6 form-group">
                                    <label>مجموع الثانوية العامة</label>
                                    <input type="number" step="0.01" name="high_school_degree"
                                           class="form-control"
                                           value="{{ old('high_school_degree') }}">
                                    <x-has-error error="high_school_degree"/>
                                </div>
                            </div>

                            <div class="row">

                                <div class="col-md-6 form-group">
                                    <label>رقم هاتف ولي الأمر</label>
                                    <input type="text" name="parent_phone" class="form-control"
                                           value="{{ old('parent_phone') }}">
                                    <x-has-error error="parent_phone"/>
                                </div>

                                <div class="col-md-6 form-group">
                                    <label>IQ</label>
                                    <input type="number" name="iq" class="form-control"
                                           value="{{ old('iq') }}">
                                    <x-has-error error="iq"/>
                                </div>
                            </div>

                            
                        </fieldset>

                        <br>

                        {{-- ================= Disability Data ================= --}}

                        <fieldset class="p-4 mx-auto w-full">

                            <legend>بيانات الإعاقة</legend>

                            @php
                                $disabilities = [
                                    'حركية', 'سمعية', 'بصرية', 'ذهنية',
                                    'امراض دم', 'اعاقات متعددة', 'صعوبات تعلم',
                                    'نفسية', 'امراض مزمنة', 'امراض قلب',
                                    'امراض مناعة', 'توحد', 'ADHD', 'اورام', 'اخري'
                                ];

                                $oldDisabilities = old('disability_type', []);
                                $oldDevices = old('use_device', []);
                            @endphp

                            <div class="row">

                                    <div class="col-md-12 form-group">
                                        <label>نوع الإعاقة <span class="text-danger">*</span></label>

                                        <div class="checkbox-group">
                                            @foreach($disabilities as $disability)
                                                <label class="mr-3 mb-2">
                                                    <input type="checkbox"
                                                        name="disability_type[]"
                                                        value="{{ $disability }}"
                                                        {{ in_array($disability, $oldDisabilities) ? 'checked' : '' }}>
                                                    {{ $disability }}
                                                </label>
                                            @endforeach
                                        </div>

                                        <x-has-error error="disability_type"/>
                                    </div>
                            </div>


                            <div class="row">
                                {{-- Mobility --}}

                                <div class="col-md-12 mb-25 disability-details"
                                     id="mobility-details" style="display:none">

                                    <div class="row">

                                        <div class="col-md-12 form-group">
                                            <label>هل تستخدم كرسي متحرك؟</label>

                                            <label class="mr-3">
                                                <input type="radio" name="use_wheelchair"
                                                       value="1"
                                                       {{ old('use_wheelchair') == '1' ? 'checked' : '' }}>
                                                نعم
                                            </label>

                                            <label class="mr-3">
                                                <input type="radio" name="use_wheelchair"
                                                       value="0"
                                                       {{ old('use_wheelchair', '0') == '0' ? 'checked' : '' }}>
                                                لا
                                            </label>
                                        </div>

                                        <div class="col-md-12 form-group"
                                             id="wheelchair-type" style="display:none">

                                            <label>نوع الكرسي المتحرك؟</label>

                                            <label class="mr-3">
                                                <input type="radio" name="wheelchair_type"
                                                       value="كهربائي"
                                                       {{ old('wheelchair_type') == 'كهربائي' ? 'checked' : '' }}>
                                                كهربائي
                                            </label>

                                            <label class="mr-3">
                                                <input type="radio" name="wheelchair_type"
                                                       value="عادي"
                                                       {{ old('wheelchair_type') == 'عادي' ? 'checked' : '' }}>
                                                عادي
                                            </label>
                                        </div>

                                        <div class="col-md-12 form-group">
                                            <label>هل تستخدم جهاز تعويضي للإعاقة الحركية؟</label>

                                            @foreach(['عكاز', 'طرف صناعي', 'أخرى'] as $device)
                                                <label class="mr-3">
                                                    <input type="checkbox" name="use_device[]"
                                                           value="{{ $device }}"
                                                           {{ in_array($device, $oldDevices) ? 'checked' : '' }}>
                                                    {{ $device }}
                                                </label>
                                            @endforeach
                                        </div>

                                    </div>
                                </div>
                            </div>


                            <div class="row">

                                {{-- Hearing --}}

                                <div class="col-md-12 mb-25 disability-details"
                                     id="hearing-details" style="display:none">

                                    <div class="form-group">
                                        <label>هل تستخدم جهاز تعويضي للإعاقة السمعية؟</label>

                                        @foreach(['سماعة', 'أخرى'] as $device)
                                            <label class="mr-3">
                                                <input type="checkbox" name="use_device[]"
                                                       value="{{ $device }}"
                                                       {{ in_array($device, $oldDevices) ? 'checked' : '' }}>
                                                {{ $device }}
                                            </label>
                                        @endforeach
                                    </div>

                                </div>
                            </div>

                                {{-- Vision --}}
                            <div class="row">

                                <div class="col-md-12 mb-25 disability-details"
                                     id="vision-details" style="display:none">

                                    <div class="form-group">
                                        <label>هل تستخدم عصا بيضاء؟</label>

                                        <label class="mr-3">
                                            <input type="radio" name="use_white_stick"
                                                   value="1"
                                                   {{ old('use_white_stick') == '1' ? 'checked' : '' }}>
                                            نعم
                                        </label>

                                        <label class="mr-3">
                                            <input type="radio" name="use_white_stick"
                                                   value="0"
                                                   {{ old('use_white_stick', '0') == '0' ? 'checked' : '' }}>
                                            لا
                                        </label>
                                    </div>

                                </div>
                            </div>

                            <div class="row">
                                <div class="col-md-6 form-group">
                                    <label>وصف الإعاقة</label>
                                    <textarea name="disability_description"
                                              class="form-control"
                                              rows="4">{{ old('disability_description') }}</textarea>
                                    <x-has-error error="disability_description"/>
                                </div>

                                <div class="col-md-6 form-group">
                                    <label>خدمات الإتاحة</label>
                                    <textarea name="availability_services"
                                              class="form-control"
                                              rows="4">{{ old('availability_services') }}</textarea>
                                    <x-has-error error="availability_services"/>
                                </div>

                                <div class="col-md-6 form-group">
                                    <label>متابعة داخل المركز</label>
                                    <select name="follows_in_center" class="form-control">
                                        <option value="1" {{ old('follows_in_center') == '1' ? 'selected' : '' }}>تم</option>
                                        <option value="0" {{ old('follows_in_center') == '0' ? 'selected' : '' }}>لم يتم</option>
                                    </select>
                                    <x-has-error error="follows_in_center"/>
                                </div>
                            </div>

                            
                        </fieldset>

                        <br>

                        {{-- ================= Attachments ================= --}}

                        <fieldset class="p-4 mx-auto w-full">

                            <legend>المستندات المطلوبة</legend>

                            <p class="text-muted">
                                يرجى رفع المستندات بصيغة JPG أو PNG أو PDF
                            </p>

                            <div class="row">

                                @php
                                    $documents = [
                                        'national_id_image' => 'صورة البطاقة الشخصية',
                                        'service_image' => 'بطاقة الخدمات المتكاملة',
                                        'medical_report_image' => 'التقرير الطبي',
                                        'psychological_report_image' => 'التقرير النفسي',
                                        'iq_test_image' => 'اختبار الذكاء',
                                    ];
                                @endphp

                                @foreach($documents as $field => $label)
                                    <div class="col-md-4 form-group mb-25">
                                        <label>{{ $label }}</label>

                                        <input type="file"
                                               name="{{ $field }}"
                                               class="form-control"
                                               accept=".jpg,.jpeg,.png,.pdf">

                                        <small class="text-muted">
                                            JPG, PNG, PDF — الحد الأقصى 5 MB
                                        </small>

                                        <x-has-error :error="$field"/>
                                    </div>
                                @endforeach

                            </div>
                        </fieldset>

                        <div class="form-actions mt-4">
                            <button type="submit" class="btn btn-primary pull-right">
                                حفظ بيانات الطالب
                                <i class="fa fa-arrow-circle-right"></i>
                            </button>
                        </div>

                    </form>

                </div>
            </div>
        </div>
    </div>
</div>

@endsection






@section('js')
<script>
$(document).ready(function () {

    // Load departments when faculty changes
    function loadDepartments(facultyId, selectedDepartment = '') {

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
                        $('<option>', {
                            value: department.id,
                            text: department.name_arabic,
                            selected: department.id == selectedDepartment
                        })
                    );
                });

                departmentSelect.prop('disabled', false);
            },

            error: function () {
                departmentSelect.html('<option value="">حدث خطأ أثناء تحميل الأقسام</option>');
            }
        });
    }

    $('#faculty_id').on('change', function () {
        loadDepartments($(this).val());
    });

    // Restore old department after validation error
    let oldFaculty = "{{ old('faculty_id') }}";
    let oldDepartment = "{{ old('department_id') }}";

    if (oldFaculty) {
        loadDepartments(oldFaculty, oldDepartment);
    }


    // Show/hide disability details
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
            $('#wheelchair-type').hide();
        }

        if (!hearing) {
            $('#hearing-details input').prop('checked', false);
        }

        if (!vision) {
            $('#vision-details input').prop('checked', false);
        }

        toggleWheelchairType();
    }

    $('input[name="disability_type[]"]').on('change', toggleDisabilityDetails);


    // Show wheelchair type only when answer is yes
    function toggleWheelchairType() {

        let useWheelchair = $('input[name="use_wheelchair"]:checked').val();

        if (useWheelchair === '1') {
            $('#wheelchair-type').slideDown();
        } else {
            $('#wheelchair-type').slideUp();
            $('input[name="wheelchair_type"]').prop('checked', false);
        }
    }

    $('input[name="use_wheelchair"]').on('change', toggleWheelchairType);


    // Initialize on page load
    toggleDisabilityDetails();
    toggleWheelchairType();

});
</script>
@endsection
