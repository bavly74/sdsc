@extends('student::layouts.master')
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