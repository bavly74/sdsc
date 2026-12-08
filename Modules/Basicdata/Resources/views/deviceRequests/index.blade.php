@extends('basicdata::layouts.master')
@section('title', 'Device Requests')
@section('content')
<div class="wrap-content container" id="container">
    <!-- start: PAGE TITLE -->
    <section id="page-title" class="padding-top-15 padding-bottom-15" style="padding-bottom: 0px !important;">
        <div class="row">
            <div class="col-sm-8">
                <h1 class="mainTitle" style="font-weight: 700;">Device Requests - {{ $device->name }}</h1>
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
                            <span>Device Requests</span>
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
                    <span>Device Requests</span>
                </li>
            </ol>
        </div>
    </section>
    <!-- end: PAGE TITLE -->

    <!-- start: DYNAMIC TABLE -->
    <div class="container-fluid container-fullw bg-white">
        <div class="row">
            <div class="col-md-12">
                <h5 class="over-title margin-bottom-15">
                    <a href="{{ route('devices.index') }}" class="btn btn-default btn-sm">Back to Devices</a>
                </h5>

                <table class="table table-light sample_1 table-bordered">
                    <thead class="thead-light">
                        <tr>
                            <th class="text-center">#</th>
                            <th class="text-center">Student Name</th>
                            <th class="text-center">National ID</th>
                            <th class="text-center">Reason</th>
                            <th class="text-center">Used Before</th>
                            <th class="text-center">Medical Report</th>
                            <th class="text-center">Specialist File</th>
                            <th class="text-center">Created At</th>
                        </tr>
                    </thead>

                    <tbody>
                        @forelse($requests as $row)
                            <tr>
                                <td class="text-center">{{ $loop->iteration }}</td>

                                <td class="text-center">
                                    {{ $row->student->name ?? '-' }}
                                </td>

                                <td class="text-center">
                                    {{ $row->student->national_id ?? '-' }}
                                </td>

                                <td class="text-center">
                                    {{ $row->reason }}
                                </td>

                                <td class="text-center">
                                    {{ $row->used_before ? 'Yes' : 'No' }}
                                </td>

                                <td class="text-center">
                                    @if($row->medical_report_file)
                                        <a href="{{ asset('storage/' . ltrim($row->medical_report_file, '/')) }}"
                                           class="btn btn-primary btn-xs"
                                           target="_blank">
                                            View File
                                        </a>
                                    @else
                                        -
                                    @endif
                                </td>

                                <td class="text-center">
                                    @if($row->specialist_file)
                                        <a href="{{ asset('storage/' . ltrim($row->specialist_file, '/')) }}"
                                           class="btn btn-primary btn-xs"
                                           target="_blank">
                                            View File
                                        </a>
                                    @else
                                        -
                                    @endif
                                </td>

                                <td class="text-center">
                                    {{ $row->created_at ? $row->created_at->format('Y-m-d H:i') : '-' }}
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="8" class="text-center">
                                    No requests found.
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>

            </div>
        </div>
    </div>
</div>
@endsection
