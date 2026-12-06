@extends('basicdata::layouts.master')
@section('title' , 'View Availability Batches')
@section('content')
<div class="wrap-content container" id="container">
    <!-- start: PAGE TITLE -->
    <section id="page-title" class="padding-top-15 padding-bottom-15" style="padding-bottom: 0px !important;">
        <div class="row">
            <div class="col-sm-8">
                <h1 class="mainTitle" style="font-weight: 700;">Availability Batch Request Manager</h1>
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
                            <span>Availability Batch Request</span>
                        </a>
                    </li>
                </ul>
            </div>
            <ol class="breadcrumb" style="margin: 0 !important;">
                <li>
                    <span>Dashboard</span>
                </li>
                <li class="active">
                    <span>Edit delete Availability Batch Request</span>
                </li>
            </ol>
        </div>
    </section>
    <!-- end: PAGE TITLE -->

    
    <!-- start: DYNAMIC TABLE -->
    <div class="container-fluid container-fullw bg-white">
        <div class="row">
            <div class="col-md-12">
                {{-- @checkfor(['root','availability_batch_add'])
                <h5 class="over-title margin-bottom-15">
                    <a href="{{ route('availabilityBatches.create') }}" class="btn btn-success">Add
                        New Availability Batch</a>
                </h5>
                @endcheckfor --}}
                <table class="table table-light sample_1 table-bordered">
                    <thead class="thead-light">
                        <tr>
                            <th class="text-center">#</th>
                            <th class="text-center">Name</th>
                            <th class="text-center">National ID</th>
                            <th class="text-center">Availability</th>
                            <th class="text-center">Created At</th>
                            <th class="text-center">Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($data as $row)
                        <tr>
                            <td class="text-center">{{ $row->id }}</td>
                            <td class="text-center">
                                <p class="max-w-xs overflow-hidden overflow-ellipsis mx-auto">
                                    <a style="text-decoration: underline !important;" href="{{ route('students.show',['student'=>$row->student->id]) }}" >{{ $row->student->name ?? 'N/A' }}</a>
                                </p>
                            </td>
                            <td class="text-center">
                                <p class="max-w-xs overflow-hidden overflow-ellipsis mx-auto">
                                    {{ $row->student->national_id ?? 'N/A' }}
                                </p>
                            </td>
                            <td class="text-center">
                                <p class="max-w-xs overflow-hidden overflow-ellipsis mx-auto">
                                    {{ $row->availability->name ?? 'N/A' }}
                                </p>
                            </td>
                            <td class="text-center">
                                <p class="max-w-xs overflow-hidden overflow-ellipsis mx-auto">
                                    {{ $row->created_at ?? 'N/A' }}
                                </p>
                            </td>
                           <td class="text-center">

                                @php
                                    $statuses = [
                                        'new' => 'جديد',
                                        'under_review' => 'تحت المراجعة',
                                        'missing_documents' => 'مستندات ناقصة',
                                        'interviewed' => 'تمت المقابلة',
                                        'approved' => 'تمت الموافقة',
                                        'rejected' => 'مرفوض',
                                        'needs_document_completion' => 'يحتاج استكمال المستندات',
                                    ];
                                @endphp

                                @if($row->request_status)

                                    <span class="label label-info">
                                        {{ $statuses[$row->request_status] ?? 'غير محدد' }}
                                    </span>

                                @else

                                    <button type="button"
                                            class="btn btn-primary"
                                            data-toggle="modal"
                                            data-target="#actionModal{{ $row->id }}">
                                        <i class="fa fa-cog"></i> Action
                                    </button>

                                    {{-- Action Modal --}}
                                    <div class="modal fade"
                                        id="actionModal{{ $row->id }}"
                                        tabindex="-1"
                                        role="dialog">

                                        <div class="modal-dialog" role="document">
                                            <div class="modal-content" dir="rtl">

                                                <form action="{{ route('availabilityBatchRequests.updateStatus', ['id' => $row->id]) }}"
                                                    method="POST">

                                                    @csrf

                                                    <div class="modal-header">
                                                        <button type="button"
                                                                class="close"
                                                                data-dismiss="modal">
                                                            &times;
                                                        </button>

                                                        <h4 class="modal-title">تحديث حالة الطلب</h4>
                                                    </div>

                                                    <div class="modal-body">

                                                        <div class="form-group">
                                                            <label>حالة الطلب</label>

                                                            <select name="request_status"
                                                                    class="form-control"
                                                                    required>

                                                                <option value="">اختر حالة الطلب</option>

                                                                @foreach($statuses as $key => $status)
                                                                    <option value="{{ $key }}">
                                                                        {{ $status }}
                                                                    </option>
                                                                @endforeach

                                                            </select>
                                                        </div>

                                                    </div>

                                                    <div class="modal-footer">

                                                        <button type="submit" class="btn btn-success">
                                                            حفظ التغيير
                                                        </button>

                                                        <button type="button"
                                                                class="btn btn-default"
                                                                data-dismiss="modal">
                                                            إلغاء
                                                        </button>

                                                    </div>

                                                </form>

                                            </div>
                                        </div>
                                    </div>

                                @endif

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