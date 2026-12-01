@extends('basicdata::layouts.master')
@section('title' , 'الملف الطبي')
@section('content')
<div class="wrap-content container" id="container">
         <!-- start: PAGE TITLE -->
     <section id="page-title" class="padding-top-15 padding-bottom-15" style="padding-bottom: 0px !important;">
        <div class="row">
            <div class="col-sm-8">
                <h1 class="mainTitle" style="font-weight: 700;">الملف الطبي</h1>
                <br>
                <ul class="breadcrumbs">
                    <li>
                        <a id="first" href="#">
                            <span>You Are Here</span>
                        </a>
                    </li>
                    <li>
                        @if(request()->type == 'main')
                        @php $url = route('dashboard') @endphp
                        @elseif(request()->type == 'std')
                        @php $url = route('dashboard.studentsaffairs') @endphp
                        @elseif(request()->type == 'pstd')
                        @php $url = route('dashboard.postgraduate') @endphp
                        @else
                        @php $url = route('dashboard.community') @endphp
                        @endif
                        <a href="{{ $url }}">
                            <span>Dashboard</span>
                        </a>
                    </li>
                    <li>
                        <a href={{ route('student_center_transformation.index' , ['type' => request()->type]) }}>
                            <span>الملف الطبي</span>
                        </a>
                    </li>
                    <li>
                        <a href="#">
                            <span>الملف الطبي</span>
                        </a>
                    </li>
                </ul>
            </div>
            <ol class="breadcrumb" style="margin: 0 !important;">
                <li>
                    <span>Dashboard</span>
                </li>
                <li class="active">
                    <span>الملف الطبي</span>
                </li>
            </ol>
        </div>
    </section>


    <div class="row">
        <div class="col-md-12">
                <table style="width: 50%; border-collapse: collapse; margin: 0 auto;">
                        <tbody>
                            <tr >
                                <td style="padding: 12px; text-align: right; border: 1px solid #ddd;">{{ $data->date }}</td>
                                <td style="text-align: right; padding: 12px; border: 1px solid #ddd;">التاريخ</td>
                            </tr>
                            
                            <tr style="background-color: #f2f2f2;">
                                <td style="padding: 12px; text-align: right; border: 1px solid #ddd;">{{ $data->student->name }}</td>
                                <td style="width: 30%; text-align: right; padding: 12px; border: 1px solid #ddd;">الاسم</td>
                            </tr>
                            
                            <tr style="background-color: #f2f2f2;">
                                <td style="padding: 12px; text-align: right; border: 1px solid #ddd;">{{ $data->student->gender=='1' ?'ذكر' : 'انثي' }}</td>
                                <td style="text-align: right; padding: 12px; border: 1px solid #ddd;">النوع</td>

                            </tr>
                            <tr>
                                <td style="padding: 12px; text-align: right; border: 1px solid #ddd;">{{ $data->student->national_id }}</td>
                                <td style="text-align: right; padding: 12px; border: 1px solid #ddd;">الرقم القومي</td>

                            </tr>
                            <tr style="background-color: #f2f2f2;">
                                <td style="padding: 12px; text-align: right; border: 1px solid #ddd;">{{ $data->student->faculty->name_ar }}</td>
                                <td style="text-align: right; padding: 12px; border: 1px solid #ddd;">الكلية</td>

                            </tr>
                            <tr>
                                <td style="padding: 12px; text-align: right; border: 1px solid #ddd;">{{ $data->student->level }}</td>
                                <td style="text-align: right; padding: 12px; border: 1px solid #ddd;">الفرقة</td>

                            </tr>
                            <tr style="background-color: #f2f2f2;">
                                <td style="padding: 12px; text-align: right; border: 1px solid #ddd;">{{ $data->student->phone ?? ''}}</td>
                                <td style="text-align: right; padding: 12px; border: 1px solid #ddd;">رقم تليفون الطالب</td>

                            </tr>
                            <tr>
                                <td style="padding: 12px; text-align: right; border: 1px solid #ddd;">{{ $data->student->parent_phone ??'' }}</td>
                                <td style="text-align: right; padding: 12px; border: 1px solid #ddd;">رقم تليفون ولي الامر</td>

                            </tr>
                          
                            <tr>
                                <td style="padding: 12px; text-align: right; border: 1px solid #ddd;">{{ $data->student->disability_type }}</td>
                                <td style="text-align: right; padding: 12px; border: 1px solid #ddd;">نوع الإعاقة</td>

                            </tr>
                            <tr style="background-color: #f2f2f2;">
                                <td style="padding: 12px; text-align: right; border: 1px solid #ddd;">{{ $data->student->disability_description ??'' }}</td>
                                <td style="text-align: right; padding: 12px; border: 1px solid #ddd;">وصف الإعاقة</td>

                            </tr>
                            <tr>
                                <td style="padding: 12px; text-align: right; border: 1px solid #ddd;">{{ $data->organization }}</td>
                                <td style="text-align: right; padding: 12px; border: 1px solid #ddd;">الجهة</td>

                            </tr>
                            <tr>
                                <td style="padding: 12px; text-align: right; border: 1px solid #ddd;">{{ $data->organization_action }}</td>
                                <td style="text-align: right; padding: 12px; border: 1px solid #ddd;">المطلوب عمله من الجهة</td>

                            </tr>

                            <tr>
                                <td style="padding: 12px; text-align: right; border: 1px solid #ddd;">{{ $data->latestVisit->date ??""}}</td>
                                <td style="text-align: right; padding: 12px; border: 1px solid #ddd;">تاريخ اخر زيارة</td>

                            </tr>

                            <tr>
                                <td style="padding: 12px; text-align: right; border: 1px solid #ddd;">{{ $data->latestVisit->consultation ??'' }}</td>
                                <td style="text-align: right; padding: 12px; border: 1px solid #ddd;">التشخيص</td>

                            </tr>

                        </tbody>
                </table>
                <a href="{{ route('visits.pdf',['id'=>$data->id]) }}" style="margin-left: 50%;"  class="btn btn-primary mb-3 mt-3">Download PDF</a>

        </div>
    </div>

 
</div>
@endsection