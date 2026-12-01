@extends('layouts.master')
@section('css')
<link rel="stylesheet" href="{{ asset(mix('/css/custom.css')) }}">
<link rel="stylesheet" href="{{ asset(mix('/css/app.css')) }}">
<link rel="stylesheet" href="{{ asset('/css/swiper-bundle.min.css') }}">
<style>
    .se_icon {
        border: 5px solid var(--main--color);
        border-radius: 25px;
        padding: 20px;
    }

    .se_icon_3 {
        padding: 20px 25px !important;
    }
</style>
@endsection
@section('title' , __('lang.home'))
@section('content')
@if($popUp)
@include('includes.home.popup')
@endif
@if($sliders->count() > 0)
@include('includes.home.slider')
@endif
@if($about)
@if($about->{localized('about_mission')} && $about->{localized('about_vission')} && $about->image)
@include('includes.home.about')
@endif
@endif
<!--
<div id="rs-calltoaction" class="rs-calltoaction pt-5 bg4 mt-50 mb-50 relative e_services"
    style="background-image: url(https://keenitsolutions.com/products/html/edulearn/edulearn-demo/images/bg/testimonial-bg.jpg)">
    <div class="bg-black absolute left-0 top-0 w-full h-full opacity-50 z-0"></div>
    <div class="container">
        <div class="rs-cta-inner text-center">
            <div class="sec-title mb-4 text-center">
                <h2 class="white-color">@lang('lang.asu_services')</h2>
            </div>
            <p class="white-color relative my-5 font-bold">يمكنك الحصول على جميع الخدمات الالكترونية من خلال الروابط
                التالية، حيث يمكنك اختيار البوابة المراد الدخول اليها</p>
            <div class="row">
                <div class="col-lg-4 text-white mb-5 lg:!mb-0">
                    <a href="https://ums.asu.edu.eg/" class="text-white">
                        <span class="block mb-3">
                            <i class="fas fa-5x se_icon fa-book-reader"></i>
                        </span>
                        <span class="font-bold text-white text-lg">@lang('lang.students')</span>
                    </a>
                </div>
                <div class="col-lg-4  mb-5 lg:!mb-0">
                    <a href="https://staff.asu.edu.eg/en/login" class="text-white">
                        <span class="block mb-3">
                            <i class="fa fa-5x se_icon fa-users"></i>
                        </span>
                        <span class="font-bold text-white text-lg"> @lang('lang.staff')</span>
                    </a>
                </div>
                <div class="col-lg-4 text-white mb-5 lg:!mb-0">
                    <a href="https://ums.asu.edu.eg/PGApplicationRegister" class="text-white">
                        <span class="block mb-3">
                            <i class="fas fa-5x se_icon_3 se_icon fa-user-graduate"></i>
                        </span>
                        <span class="font-bold text-white text-lg"> @lang('lang.pstd') </span>
                    </a>
                </div>
            </div>
        </div>
    </div>
</div>
-->

@if($banner)
@if($banner->image && $banner->{localized('title')} && $banner->{localized('body')})
@include('includes.home.banner')
@endif
@endif

@if($news->count() > 0 || $events->count() > 0 || $announcements->count() > 0)
@include('includes.home.news&events')
@endif
@if($services->count() > 0)
@include('includes.home.services')
@endif

@if($block)

@if($block->{localized('title')} && $block->{localized('body')} && $block->image)
@include('includes.home.block')
@endif

@endif

@if(count($centers) > 0)
@include('includes.home.courses-categories')
@endif

<!--bavly-->
@include('includes.home.disabled-video')

@if($stats)
@include('includes.home.stats')
@endif
@if($testimonial->count() > 0)
@include('includes.home.testmonials')
@endif
@if($gallery->count() > 0)
@include('includes.home.gallery')
@endif
@endsection
@section('js')
<script src="{{ asset(mix('/js/app.js')) }}"></script>
<script src="{{ asset('/js/swiper-bundle.min.js') }}"></script>
<script src="{{ asset(mix('/js/slider.js')) }}"></script>
<script>
    $('#popUp').modal('show')
</script>
@endsection