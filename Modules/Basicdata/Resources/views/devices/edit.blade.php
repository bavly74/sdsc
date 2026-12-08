@extends('basicdata::layouts.master')
@section('title', 'Edit Device')
@section('content')
<div class="wrap-content container" id="container">
    <!-- start: PAGE TITLE -->
    <section id="page-title" class="padding-top-15 padding-bottom-15" style="padding-bottom: 0px !important;">
        <div class="row">
            <div class="col-sm-8">
                <h1 class="mainTitle" style="font-weight: 700;">Device Manager</h1>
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
                        <a href="{{ route('devices.index') }}">
                            <span>Devices</span>
                        </a>
                    </li>
                    <li>
                        <a href="#">
                            <span>Edit Device</span>
                        </a>
                    </li>
                </ul>
            </div>
            <ol class="breadcrumb" style="margin: 0 !important;">
                <li>
                    <span>Dashboard</span>
                </li>
                <li>
                    <a href="{{ route('devices.index') }}">Devices</a>
                </li>
                <li class="active">
                    <span>Edit Device</span>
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

                    @if($errors->any())
                        <div class="alert alert-danger">
                            <ul>
                                @foreach($errors->all() as $error)
                                    <li>{{ $error }}</li>
                                @endforeach
                            </ul>
                        </div>
                    @endif

                    <form action="{{ route('devices.update', $device->id) }}" method="POST">
                        @csrf
                        @method('PATCH')

                        <fieldset class="p-4 mx-auto w-full">
                            <legend>Edit Device</legend>

                            {{-- Device Name --}}
                            <div class="form-group">
                                <label>Device Name</label>
                                <input type="text"
                                    name="name"
                                    class="form-control"
                                    value="{{ old('name', $device->name) }}"
                                    placeholder="Enter device name"
                                    required>
                            </div>

                            <div class="form-group">
                                <label>Available Quantity</label>
                                <input type="number"
                                    name="available_quantity"
                                    class="form-control"
                                    value="{{ old('available_quantity', $device->available_quantity) }}"
                                    min="0"
                                    required>
                            </div>

                            <div class="form-group">
                                <label>Received Quantity</label>
                                <input type="number"
                                    name="received_quantity"
                                    class="form-control"
                                    value="{{ old('received_quantity', $device->received_quantity) }}"
                                    min="0"
                                    required>
                            </div>

                            <div class="form-group">
                                <label>Maintenance Quantity</label>
                                <input type="number"
                                    name="maintenance_quantity"
                                    class="form-control"
                                    value="{{ old('maintenance_quantity', $device->maintenance_quantity) }}"
                                    min="0"
                                    required>
                            </div>

                            <div class="form-group">
                                <label>Remaining Quantity</label>
                                <input type="number"
                                    name="remaining_quantity"
                                    class="form-control"
                                    value="{{ old('remaining_quantity', $device->remaining_quantity) }}"
                                    min="0"
                                    required>
                            </div>

                            <div class="form-actions">
                                <a href="{{ route('devices.index') }}" class="btn btn-default">
                                    Cancel
                                </a>
                                <button type="submit" class="btn btn-primary pull-right">
                                    Update <i class="fa fa-arrow-circle-right"></i>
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
