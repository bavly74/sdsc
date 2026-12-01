@extends('layouts.master')
@section('title' , 'Registration status')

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

<div class="container py-5">
    <div class="row justify-content-center">
        <div class="col-md-7">

            <div class="card shadow-sm border-0 p-4 text-center">

                <h3 class="mb-3">الاستعلام عن حالة التسجيل</h3>

                <p class="text-muted mb-4">
                    أدخل الرقم القومي للاستعلام عن بياناتك وحالة طلب التسجيل
                </p>

                @if(session('error'))
                    <div class="alert alert-danger">
                        {{ session('error') }}
                    </div>
                @endif

                <form action="{{ route('student.search') }}" method="GET">
                

                    <div class="form-group text-right">
                        <label>الرقم القومي</label>

                        <input
                            type="text"
                            name="national_id"
                            class="form-control text-center"
                            maxlength="14"
                            placeholder="أدخل الرقم القومي المكون من 14 رقم"
                            value="{{ old('national_id') }}"
                            required
                        >

                        @error('national_id')
                            <small class="text-danger">{{ $message }}</small>
                        @enderror
                    </div>

                    <button type="submit" class="btn btn-primary btn-block mt-3">
                        استعلام عن حالة الطلب
                    </button>

                </form>

            </div>
        </div>
    </div>
</div>
@endsection