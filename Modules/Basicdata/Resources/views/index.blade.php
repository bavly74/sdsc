@extends('basicdata::layouts.master')
@section('title' , 'Dashboard')
@section('content')
<div class="wrap-content container" id="container">
    <!-- start: PAGE TITLE -->
    <section id="page-title" class="padding-top-15 padding-bottom-15">
        <div class="row">
            <div class="col-sm-8">
                <h1 class="mainTitle" style="font-weight: 700;">Dashboard </h1>
            </div>.
            <ol class="breadcrumb" style="margin: 0 !important;">
                <li>
                    <span>Dashboard </span>
                </li>
            </ol>
        </div>
    </section>
    @checkfor(['sdsc_healthcare_center'])
    <div style="text-align: center;"> <br>
        <span class="text-xl" style="font-size:30px;font-weight:bold" >نظام الرعاية الصحية</span>
    </div> <br>

    <div class="col-lg-12 mt-5">
        <div class="row flex justify-center flex-wrap">
           
            <div class="col-md-3 p-3 flex shadow-md rounded-md justify-between mx-1 mb-4">
                <div class="data w-2/4">
                    <span class="text-xl">عدد الاستمارات الطبية</span>
                    <span class="block italic text-lg">{{ $files }}</span>
                </div>
                <div class="icon" style="align-self: center">
                    <i class="fa fa-files-o fa-3x"></i>
                </div>
            </div>
            <div class="col-md-3 p-3 flex shadow-md rounded-md justify-between mx-1 mb-4">
                <div class="data w-2/4">
                    <span class="text-xl">عدد الزيارات</span>
                    <span class="block italic text-lg">{{ $visits }}</span>
                </div>
                <div class="icon" style="align-self: center">
                    <i class="fa fa-users fa-3x"></i>
                </div>
            </div>

            <div class="col-md-3 p-3 flex shadow-md rounded-md justify-between mx-1 mb-4">
                <div class="data w-2/4">
                    <span class="text-xl">عدد الملفات الطبية</span>
                    <span class="block italic text-lg">{{ $files }}</span>
                </div>
                <div class="icon" style="align-self: center">
                    <i class="fa fa-cubes fa-3x"></i>
                </div>
            </div>
          

        </div><br>
            <div class="col-lg-12 mb-3">
                <div class="col-lg-10 float-none mx-auto">
                    <div class="row">
                        <div class="col-lg-4 ml-4">
                            @checkfor(['root' , 'std_center_transformation_view'])
                            <a href="{{ route('student_center_transformation.index') }}" class="btn btn-info btn-lg btn-block">
                                 عرض استمارات الطلاب
                            </a>
                            @endcheckfor
                            @checkfor(['root' , 'visits_view'])
                            <a href="{{ route('visits.index') }}"
                                class="btn btn-success btn-lg btn-block !mt-3 block">
                                مستشفي الطلاب
                            </a>
                            @endcheckfor
                            @checkfor(['root' , 'visits_all_view'])
                            <a href="{{ route('visits.showAllVisits') }}" class="btn btn-warning btn-lg btn-block !mt-3 block">
                                عرض كل الزيارات
                            </a>
                            @endcheckfor
                        </div>
                        <div class="col-lg-7">
                            <div id="calendar" class="vanilla-calendar"></div>
                        </div>
                    </div>
                </div>
        </div>
    </div>
    @else
    <div class="col-lg-12 mt-5">
        <div class="row flex justify-center flex-wrap">
            <div class="col-md-3 p-3 flex shadow-md rounded-md justify-between mx-1 mb-4">
                <div class="data w-2/4">
                    <span class="text-xl">Sliders</span>
                    <span class="block italic text-lg">{{ $sliders }}</span>
                </div>
                <div class="icon" style="align-self: center">
                    <i class="fa fa-photo fa-3x"></i>
                </div>
            </div>
            <div class="col-md-3 p-3 flex shadow-md rounded-md justify-between mx-1 mb-4">
                <div class="data w-2/4">
                    <span class="text-xl">News</span>
                    <span class="block italic text-lg">{{ $news }}</span>
                </div>
                <div class="icon" style="align-self: center">
                    <i class="fa fa-file fa-3x"></i>
                </div>
            </div>
            <div class="col-md-3 p-3 flex shadow-md rounded-md justify-between mx-1 mb-4">
                <div class="data w-2/4">
                    <span class="text-xl">Events</span>
                    <span class="block italic text-lg">{{ $events }}</span>
                </div>
                <div class="icon" style="align-self: center">
                    <i class="fa fa-calendar fa-3x"></i>
                </div>
            </div>
            <div class="col-md-3 p-3 flex shadow-md rounded-md justify-between mx-1 mb-4">
                <div class="data w-2/4">
                    <span class="text-xl">Announcements</span>
                    <span class="block italic text-lg">{{ $announcements }}</span>
                </div>
                <div class="icon" style="align-self: center">
                    <i class="fa fa-bullhorn fa-3x"></i>
                </div>
            </div>
            <div class="col-md-3 p-3 flex shadow-md rounded-md justify-between mx-1 mb-4">
                <div class="data w-2/4">
                    <span class="text-xl">Pages</span>
                    <span class="block italic text-lg">{{ $pages }}</span>
                </div>
                <div class="icon" style="align-self: center">
                    <i class="fa fa-files-o fa-3x"></i>
                </div>
            </div>
            <div class="col-md-3 p-3 flex shadow-md rounded-md justify-between mx-1 mb-4">
                <div class="data w-2/4">
                    <span class="text-xl">Users</span>
                    <span class="block italic text-lg">{{ $users }}</span>
                </div>
                <div class="icon" style="align-self: center">
                    <i class="fa fa-users fa-3x"></i>
                </div>
            </div>

            <div class="col-md-3 p-3 flex shadow-md rounded-md justify-between mx-1 mb-4">
                <div class="data w-2/4">
                    <span class="text-xl">Services</span>
                    <span class="block italic text-lg">{{ $services }}</span>
                </div>
                <div class="icon" style="align-self: center">
                    <i class="fa fa-cubes fa-3x"></i>
                </div>
            </div>
            <div class="col-md-3 p-3 flex shadow-md rounded-md justify-between mx-1 mb-4">
                <div class="data w-2/4">
                    <span class="text-xl">Center & Units</span>
                    <span class="block italic text-lg">{{ $centers }}</span>
                </div>
                <div class="icon" style="align-self: center">
                    <i class="fa fa-university fa-3x"></i>
                </div>
            </div>
            <div class="col-md-3 p-3 flex shadow-md rounded-md justify-between mx-1 mb-4">
                <div class="data w-2/4">
                    <span class="text-xl">Gallery Images</span>
                    <span class="block italic text-lg">{{ $gallery }}</span>
                </div>
                <div class="icon" style="align-self: center">
                    <i class="fas fa-images fa-3x"></i>
                </div>
            </div>
        </div>
    </div>
    <div class="col-lg-12 mb-3">
        <div class="col-lg-10 float-none mx-auto">
            <div class="row">
                <div class="col-lg-4 ml-4">
                    @checkfor(['root' , 'view_std'])
                    <a href="{{ route('dashboard.studentsaffairs') }}" class="btn btn-info btn-lg btn-block">
                        <i class="fas fa-book-reader"></i> Students Affairs
                    </a>
                    @endcheckfor
                    @checkfor(['root' , 'view_pstd'])
                    <a href="{{ route('dashboard.postgraduate') }}"
                        class="btn btn-success btn-lg btn-block !mt-3 block">
                        <i class="fas fa-user-graduate"></i> Postgraduate Affairs
                    </a>
                    @endcheckfor
                    @checkfor(['root' , 'view_ce'])
                    <a href="{{ route('dashboard.community') }}" class="btn btn-warning btn-lg btn-block !mt-3 block">
                        <i class="fas fa-users"></i> Community Sector
                    </a>
                    @endcheckfor
                </div>
                <div class="col-lg-7">
                    <div id="calendar" class="vanilla-calendar"></div>
                </div>
            </div>
        </div>
    </div>
    @endcheckfor
</div>
@endsection
@section('js')
<script src="{{ asset('/js/dashboard/vanilla-calendar-min.js') }}"></script>
<script>
    new VanillaCalendar({
        selector: "#calendar"
    });
</script>
@endsection