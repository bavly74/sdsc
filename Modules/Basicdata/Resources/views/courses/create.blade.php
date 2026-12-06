@extends('basicdata::layouts.master')
@section('title' , 'Create Course')
@section('content')
<div class="wrap-content container" id="container">
    <!-- start: PAGE TITLE -->
    <section id="page-title" class="padding-top-15 padding-bottom-15" style="padding-bottom: 0px !important;">
        <div class="row">
            <div class="col-sm-8">
                <h1 class="mainTitle" style="font-weight: 700;">Course Manager</h1>
                <br>
                <ul class="breadcrumbs">
                    <li>
                        <a id="first" href="#">
                            <span>You Are Here</span>
                        </a>
                    </li>
                    <li>
                        <a href="{{ route('dashboard') }}">
                            <span>Dashboard</span>
                        </a>
                    </li>
                    <li>
                        <a href="#">
                            <span>Course</span>
                        </a>
                    </li>
                </ul>
            </div>
            <ol class="breadcrumb" style="margin: 0 !important;">
                <li>
                    <span>Dashboard</span>
                </li>
                <li class="active">
                    <span>Create Course</span>
                </li>
            </ol>
        </div>
    </section>
    <!-- end: PAGE TITLE -->


        <!-- start: YOUR CONTENT HERE -->

    <div class="container-fluid container-fullw">
        <div class="row">
            <div class="col-md-12">
                <div class="box-register">
                    
                    <form action="{{ route('courses.store') }}" method="POST">
                        @csrf

                        <fieldset class="p-4 mx-auto w-full">
                            <legend>Add Course</legend>

                            {{-- Course Name --}}
                            <div class="form-group">
                                <label>Course Name</label>
                                <input type="text"
                                    name="name"
                                    class="form-control"
                                    value="{{ old('name') }}"
                                    placeholder="Enter course name"
                                    required>
                            </div>

                            {{-- Description --}}
                            <div class="form-group">
                                <label>Description</label>
                                <textarea name="description"
                                        class="form-control"
                                        rows="4"
                                        placeholder="Enter course description">{{ old('description') }}</textarea>
                            </div>

                            {{-- Target Audience --}}
                            <div class="form-group">
                                <label>Target Audience</label>
                                <input type="text"
                                    name="target_audience"
                                    class="form-control"
                                    value="{{ old('target_audience') }}"
                                    placeholder="Enter target audience"
                                    required>
                            </div>

                            {{-- Days --}}
                            <div class="form-group">
                                <label>Course Days</label>

                                <div class="row">
                                    @php
                                        $days = [
                                            'sunday' => 'الأحد',
                                            'monday' => 'الإثنين',
                                            'tuesday' => 'الثلاثاء',
                                            'wednesday' => 'الأربعاء',
                                            'thursday' => 'الخميس',
                                        ];
                                    @endphp

                                    @foreach($days as $key => $day)
                                        <div class="col-md-2 col-sm-4 col-xs-6">
                                            <label>
                                                <input type="checkbox"
                                                    name="days[]"
                                                    value="{{ $key }}"
                                                    {{ in_array($key, old('days', [])) ? 'checked' : '' }}>
                                                {{ $day }}
                                            </label>
                                        </div>
                                    @endforeach
                                </div>
                            </div>

                            {{-- Duration --}}
                            <div class="form-group">
                                <label>Duration</label>
                                <input type="text"
                                    name="duration"
                                    class="form-control"
                                    value="{{ old('duration') }}"
                                    placeholder="Example: 3 months"
                                    required>
                            </div>

                            {{-- Total Students --}}
                            <div class="form-group">
                                <label>Total Number of Students</label>
                                <input type="number"
                                    name="total_number_of_students"
                                    class="form-control"
                                    value="{{ old('total_number_of_students') }}"
                                    min="1"
                                    required>
                            </div>

                            {{-- Date --}}
                            <div class="form-group">
                                <label>Course Date</label>
                                <input type="date"
                                    name="date"
                                    class="form-control"
                                    value="{{ old('date') }}"
                                    required>
                            </div>

                            {{-- Active --}}
                            <div class="form-group">
                                <label>
                                    <input type="checkbox"
                                        name="is_active"
                                        value="1"
                                        {{ old('is_active', 1) ? 'checked' : '' }}>
                                    Active
                                </label>
                            </div>

                            <div class="form-actions">
                                <button type="submit" class="btn btn-primary pull-right">
                                    Save <i class="fa fa-arrow-circle-right"></i>
                                </button>
                            </div>

                        </fieldset>
                    </form>

                </div>
            </div>
        </div>
    </div>

    <!-- end: YOUR CONTENT HERE -->
</div>
@endsection