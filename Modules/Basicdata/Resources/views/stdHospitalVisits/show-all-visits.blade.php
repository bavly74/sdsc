@extends('basicdata::layouts.master')
@section('title' , 'Student Center Transformation')
@section('content')
<div class="wrap-content container" id="container">
    <section id="page-title" class="padding-top-15 padding-bottom-15" style="padding-bottom: 0px !important;">
        <div class="row">
            <div class="col-sm-8">
                <h1 class="mainTitle" style="font-weight: 700;">ملف الطلاب</h1>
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
                            <span>ملف الطلاب</span>
                        </a>
                    </li>
                </ul>
            </div>
            <ol class="breadcrumb" style="margin: 0 !important;">
                <li>
                    <span>Dashboard</span>
                </li>
                <li class="active">
                    <span>ملف الطلاب</span>
                </li>
            </ol>
        </div>
    </section>

        <div class="visits">
            <!-- Bootstrap Tabs for Navigation -->
            <ul class="nav nav-tabs" style="display: flex;justify-content: space-around;" id="visitTabs" role="tablist">
                <li class="nav-item" role="presentation">
                    <a class="nav-link active" id="allVisitsTab" data-bs-toggle="tab" href="#allVisits" role="tab" aria-controls="allVisits" aria-selected="true">All Visits</a>
                </li>
                <li class="nav-item" role="presentation">
                    <a class="nav-link" id="weeklyVisitsTab" data-bs-toggle="tab" href="#weeklyVisits" role="tab" aria-controls="weeklyVisits" aria-selected="false">Weekly Visits</a>
                </li>
                <li class="nav-item" role="presentation">
                    <a class="nav-link" id="upcomingVisitsTab" data-bs-toggle="tab" href="#upcomingVisits" role="tab" aria-controls="upcomingVisits" aria-selected="false">Upcoming Visits</a>
                </li>
            </ul>

            <div class="tab-content" id="visitTabsContent">
                    <!-- All Visits Tab -->
                    <div class="tab-pane show active" id="allVisits" role="tabpanel" aria-labelledby="allVisitsTab">
                        <table class="table table-striped">
                            <thead>
                                <tr>
                                    <th>تاريخ الزيارة</th>
                                    <th>الاسم</th>
                                    <th>رقم التليفون</th>
                                    <th>نوع الاعاقة</th>
                                    <th>التشخيص</th>
                                    <th>تاريخ الزيارة القادمة</th>

                                </tr>
                            </thead>
                            <tbody>
                                @foreach($allVisits as $visit)
                                    <tr>
                                        <td>{{ $visit->date }}</td>
                                        <td>{{ $visit->student->student->name }}</td>
                                        <td>{{ $visit->student->student->phone }}</td>
                                        <td>{{ $visit->student->student->disability_type }}</td>
                                        <td>{{ $visit->consultation ?? '' }}</td>
                                        <td>{{ $visit->next_visit_date }}</td>
                                    </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>

                    <!-- Weekly Visits Tab -->
                    <div class="tab-pane" id="weeklyVisits" role="tabpanel" aria-labelledby="weeklyVisitsTab">
                        <table class="table table-striped">
                                <thead>
                                    <tr>
                                        <th>تاريخ الزيارة</th>
                                        <th>الاسم</th>
                                        <th>رقم التليفون</th>
                                        <th>نوع الاعاقة</th>
                                        <th>التشخيص</th>
                                        <th>تاريخ الزيارة القادمة</th>

                                    </tr>
                                </thead>
                                <tbody>
                                    @foreach($weeklyVisits as $visit)
                                        <tr>
                                            <td>{{ $visit->date }}</td>
                                            <td>{{ $visit->student->name }}</td>
                                            <td>{{ $visit->student->std_phone }}</td>
                                            <td>{{ $visit->student->disability_type }}</td>
                                            <td>{{ $visit->consultation }}</td>
                                            <td>{{ $visit->next_visit_date }}</td>
                                        </tr>
                                    @endforeach
                                </tbody>
                            </table>
                    </div>

                    <!-- Upcoming Visits Tab -->
                    <div class="tab-pane" id="upcomingVisits" role="tabpanel" aria-labelledby="upcomingVisitsTab">
                        <table class="table table-striped">
                            <thead>
                                <tr>
                                    <th>تاريخ الزيارة</th>
                                    <th>الاسم</th>
                                    <th>رقم التليفون</th>
                                    <th>نوع الاعاقة</th>
                                    <th>التشخيص</th>
                                    <th>تاريخ الزيارة القادمة</th>

                                </tr>
                            </thead>
                            <tbody>
                                @foreach($upcomingVisits as $visit)
                                    <tr>
                                        <td>{{ $visit->date }}</td>
                                        <td>{{ $visit->student->name }}</td>
                                        <td>{{ $visit->student->std_phone }}</td>
                                        <td>{{ $visit->student->disability_type }}</td>
                                        <td>{{ $visit->consultation }}</td>
                                        <td>{{ $visit->next_visit_date }}</td>
                                    </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
             </div>

         </div>






    
</div>
@endsection

@section('js')
<script src="https://cdn.jsdelivr.net/npm/@popperjs/core@2.9.3/dist/umd/popper.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0-alpha1/dist/js/bootstrap.min.js"></script>
@endsection
