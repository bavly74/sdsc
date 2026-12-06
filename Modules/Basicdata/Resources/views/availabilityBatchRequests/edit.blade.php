@extends('basicdata::layouts.master')
@section('title' , 'Create Availability Batch')
@section('content')
<div class="wrap-content container" id="container">
    <!-- start: PAGE TITLE -->
    <section id="page-title" class="padding-top-15 padding-bottom-15" style="padding-bottom: 0px !important;">
        <div class="row">
            <div class="col-sm-8">
                <h1 class="mainTitle" style="font-weight: 700;">Availability Batch Manager</h1>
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
                            <span>Availability Batch</span>
                        </a>
                    </li>
                </ul>
            </div>
            <ol class="breadcrumb" style="margin: 0 !important;">
                <li>
                    <span>Dashboard</span>
                </li>
                <li class="active">
                    <span>Edit Availability Batch</span>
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
                    <form action="{{ route('availabilityBatches.update',['batch'=>$batch->id]) }}" method="POST">
                        @csrf
                        @method('PATCH')

                        <fieldset class="p-4 mx-auto w-full">
                            <legend>Edit Availability Batch</legend>

                            {{-- Title --}}
                            <div class="row">
                                <div class="form-group col-md-12">
                                    <label>Title</label>
                                    <input
                                        type="text"
                                        class="form-control"
                                        name="title"
                                        value="{{ old('title', $batch->title) }}"
                                        required
                                    >
                                    <x-has-error error="title" />
                                </div>
                            </div>

                            {{-- Availabilities --}}
                            <div class="row">
                                <div class="form-group col-md-12">
                                    <label>Availabilities</label>

                                    @foreach($availabilities as $availability)
                                        <div class="checkbox">
                                            <label>
                                                <input
                                                    type="checkbox"
                                                    name="availabilities[]"
                                                    value="{{ $availability->id }}"
                                                    {{
                                                        in_array(
                                                            $availability->id,
                                                            old(
                                                                'availabilities',
                                                                $batch->availabilities->pluck('id')->toArray()
                                                            )
                                                        ) ? 'checked' : ''
                                                    }}
                                                >
                                                {{ $availability->name }}
                                            </label>
                                        </div>
                                    @endforeach

                                    <x-has-error error="availabilities" />
                                </div>
                            </div>

                            {{-- Is Active --}}
                            <div class="row">
                                <div class="form-group col-md-12">
                                    <label>Is Active</label>

                                    <div>
                                        <label class="radio-inline">
                                            <input
                                                type="radio"
                                                name="is_active"
                                                value="1"
                                                {{ $batch->is_active == 1 ? 'checked' : '' }}
                                            >
                                            Yes
                                        </label>

                                        <label class="radio-inline">
                                            <input
                                                type="radio"
                                                name="is_active"
                                                value="0"
                                                {{ $batch->is_active == 0 ? 'checked' : '' }}
                                            >
                                            No
                                        </label>
                                    </div>

                                    <x-has-error error="is_active" />
                                </div>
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