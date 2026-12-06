@extends('basicdata::layouts.master')
@section('title' , 'View Availability Batches')
@section('content')
<div class="wrap-content container" id="container">
    <!-- start: PAGE TITLE -->
    <section id="page-title" class="padding-top-15 padding-bottom-15" style="padding-bottom: 0px !important;">
        <div class="row">
            <div class="col-sm-8">
                <h1 class="mainTitle" style="font-weight: 700;">Availability Batches Manager</h1>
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
                            <span>Availability Batches</span>
                        </a>
                    </li>
                </ul>
            </div>
            <ol class="breadcrumb" style="margin: 0 !important;">
                <li>
                    <span>Dashboard</span>
                </li>
                <li class="active">
                    <span>Edit delete Availability Batches</span>
                </li>
            </ol>
        </div>
    </section>
    <!-- end: PAGE TITLE -->

    
    <!-- start: DYNAMIC TABLE -->
    <div class="container-fluid container-fullw bg-white">
        <div class="row">
            <div class="col-md-12">
                @checkfor(['root','availability_batch_add'])
                <h5 class="over-title margin-bottom-15">
                    <a href="{{ route('availabilityBatches.create') }}" class="btn btn-success">Add
                        New Availability Batch</a>
                </h5>
                @endcheckfor
                <table class="table table-light sample_1 table-bordered">
                    <thead class="thead-light">
                        <tr>
                            <th class="text-center">#</th>
                            <th class="text-center">Title</th>
                            <th class="text-center">Is Active</th>
                            <th class="text-center">Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($data as $row)
                        <tr>
                            <td class="text-center">{{ $row->id }}</td>
                            <td class="text-center">
                                <p class="max-w-xs overflow-hidden overflow-ellipsis mx-auto">
                                    {{ $row->title ?? 'N/A' }}
                                </p>
                            </td>
                            <td class="text-center">
                                <p class="max-w-xs overflow-hidden overflow-ellipsis mx-auto">
                                    {{ $row->is_active == 1  ?'Active' : 'In Active' }}
                                </p>
                            </td>
                            <td class="text-center">
                                <div style="display: flex; justify-content: center; align-items: center; gap: 8px;">
                                    @checkfor(['root','availability_batch_edit'])
                                        <a href="{{ route('availabilityBatches.edit', ['batch' => $row->id]) }}"
                                        class="btn btn-warning">
                                            Edit
                                        </a>
                                    @endcheckfor

                                    @checkfor(['root','availability_batch_delete'])
                                    <form action="{{ route('availabilityBatches.delete', ['batch' => $row->id]) }}"
                                        method="POST"
                                        onsubmit="return confirm('Are You Sure ?')">

                                        @csrf
                                        @method('DELETE')

                                        <button type="submit" class="btn btn-danger">
                                            Delete
                                        </button>
                                    </form>
                                    @endcheckfor

                                    @checkfor(['root','availability_batch_request_view'])
                                    <a href="{{ route('availabilityBatchRequests.index', ['batch' => $row->id]) }}"
                                        class="btn btn-info">
                                        View
                                    </a>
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