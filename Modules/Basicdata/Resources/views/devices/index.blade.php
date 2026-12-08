@extends('basicdata::layouts.master')
@section('title' , 'Devices')
@section('content')
<div class="wrap-content container" id="container">
        <!-- start: PAGE TITLE -->
    <section id="page-title" class="padding-top-15 padding-bottom-15" style="padding-bottom: 0px !important;">
        <div class="row">
            <div class="col-sm-8">
                <h1 class="mainTitle" style="font-weight: 700;">Devices Manager</h1>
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
                            <span>Devices</span>
                        </a>
                    </li>
                </ul>
            </div>
            <ol class="breadcrumb" style="margin: 0 !important;">
                <li>
                    <span>Dashboard</span>
                </li>
                <li class="active">
                    <span>Create Devices</span>
                </li>
            </ol>
        </div>
    </section>
    <!-- end: PAGE TITLE -->

    <!-- start: DYNAMIC TABLE -->
    <div class="container-fluid container-fullw bg-white">
        <div class="row">
            <div class="col-md-12">
                @checkfor(['root','devices_add'])
                <h5 class="over-title margin-bottom-15">
                    <a href="{{ route('devices.create') }}" class="btn btn-success">Add
                        New Device</a>
                </h5>
                @endcheckfor
                <table class="table table-light sample_1 table-bordered">
                    <thead class="thead-light">
                        <tr>
                            <th class="text-center">#</th>
                            <th class="text-center">Name</th>
                            <th class="text-center">Available Quantity</th>
                            <th class="text-center">Received Quantity</th>
                            <th class="text-center">Maintenance Quantity</th>
                            <th class="text-center">Remaining Quantity</th>
                            <th class="text-center">Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($data as $row)
                        <tr>
                            <td class="text-center">{{ $row->id }}</td>
                            <td class="text-center">
                                {{ $row->name }}
                            </td>
                            <td class="text-center">
                                {{ $row->available_quantity }}
                            </td>
                            <td class="text-center">
                                {{ $row->received_quantity }}
                            </td>
                            <td class="text-center">
                                {{ $row->maintenance_quantity }}
                            </td>
                            <td class="text-center">
                                {{ $row->remaining_quantity }}
                            </td>
                            <td class="text-center">
                                <div style="display: flex; justify-content: center; align-items: center; gap: 8px;">
                                    @checkfor(['root', 'devices_edit'])
                                    <a href="{{ route('devices.edit', $row->id) }}" class="btn btn-warning btn-sm">Edit</a>
                                    @endcheckfor

                                    @checkfor(['root', 'devices_delete'])
                                    <form action="{{ route('devices.delete', $row->id) }}"
                                          method="POST"
                                          onsubmit="return confirm('Are You Sure ?')"
                                          style="margin: 0;">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="btn btn-danger btn-sm">Delete</button>
                                    </form>
                                    @endcheckfor

                                    @checkfor(['root', 'devices_view_requests', 'devices_view'])
                                    <a href="{{ route('devices.showRequests', $row->id) }}" class="btn btn-info btn-sm">View Requests</a>
                                    @endcheckfor
                                </div>
                            </td>
                        </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>

@endsection