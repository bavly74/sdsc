@extends('basicdata::layouts.master')
@section('title' , 'Course Requests')
@section('content')
<div class="wrap-content container" id="container">
        <!-- start: PAGE TITLE -->
    <section id="page-title" class="padding-top-15 padding-bottom-15" style="padding-bottom: 0px !important;">
        <div class="row">
            <div class="col-sm-8">
                <h1 class="mainTitle" style="font-weight: 700;">Course Requests Manager</h1>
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
                            <span>Course Requests</span>
                        </a>
                    </li>
                </ul>
            </div>
            <ol class="breadcrumb" style="margin: 0 !important;">
                <li>
                    <span>Dashboard</span>
                </li>
                <li class="active">
                    <span>Create Course Requests</span>
                </li>
            </ol>
        </div>
    </section>
    <!-- end: PAGE TITLE -->

    <!-- start: DYNAMIC TABLE -->
    <div class="container-fluid container-fullw bg-white">
        <div class="row">
            <div class="col-md-12">
                
                <table class="table table-light sample_1 table-bordered">
                    <thead class="thead-light">
                        <tr>
                            <th class="text-center">#</th>
                            <th class="text-center">Student Name</th>
                            <th class="text-center">National ID</th>
                            <th class="text-center">Attended Before</th>
                            <th class="text-center">Attended Related Course Before</th>
                            <th class="text-center">Waiting List</th>
                            <th class="text-center">Comments</th>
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
                                    {{ $row->attended_before ? 'Yes' : 'No' }}
                                </td>

                                <td class="text-center">
                                    {{ $row->attended_at_related_before ? 'Yes' : 'No' }}
                                </td>

                                <td class="text-center">
                                    @if($row->is_waiting_list)
                                        <span class="label label-warning">Waiting List</span>
                                    @else
                                        <span class="label label-success">Regular</span>
                                    @endif
                                </td>

                                <td class="text-center">
                                    {{ $row->comments ?? '-' }}
                                </td>

                                <td class="text-center">
                                    {{ $row->created_at->format('Y-m-d H:i') }}
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="9" class="text-center">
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