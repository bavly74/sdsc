@extends('basicdata::layouts.master')
@section('title' , 'Show Student Transformation')

@section('content')
<div class="wrap-content container" id="container">
         <!-- start: PAGE TITLE -->
     <section id="page-title" class="padding-top-15 padding-bottom-15" style="padding-bottom: 0px !important;">
        <div class="row">
            <div class="col-sm-8">
                <h1 class="mainTitle" style="font-weight: 700;">عرض زيارات الطالب</h1>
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
                        <a href={{ route('visits.index' , ['type' => request()->type]) }}>
                            <span>زيارات الطلاب</span>
                        </a>
                    </li>
                    <li>
                        <a href="#">
                            <span>عرض زيارات الطالب</span>
                        </a>
                    </li>
                </ul>
            </div>
            <ol class="breadcrumb" style="margin: 0 !important;">
                <li>
                    <span>Dashboard</span>
                </li>
                <li class="active">
                    <span>عرض زيارات الطالب</span>
                </li>
            </ol>
        </div>
    </section>




    <div class="container-fluid container-fullw bg-white">
        <h1 class="mainTitle" style="color:black;font-size:22px;text-align: center;direction: rtl;">اسم الطالب: {{$student->student->name}}</h1>
        <h1 class="mainTitle"  style="color:black;font-size:22px;text-align: center;direction: rtl;">نوع الاعاقة:  @foreach(explode(',', $student->student->disability_type) as $disability){{ $disability }} - @endforeach</h1>
        <div class="row">
            <div class="col-md-12">
                <table class="table table-light sample_1 table-bordered">
                    <thead class="thead-light">
                        <tr>
                            <th class="text-center">#</th>
                            <th class="text-center">تاريخ الزيارة</th>
                            <th class="text-center">العلاج</th>
                            <th class="text-center">التشخيص</th>
                            <th class="text-center">التقارير الطبية</th>
                            <th class="text-center">الروشتة</th>
                            <th class="text-center">الاشعة </th>
                            <th class="text-center">التحاليل</th>
                            <th class="text-center">اخري</th>
                            <th class="text-center">العمليات</th>

                        </tr>
                    </thead>
                    <tbody>
                        @foreach($data as $i=>$row)
                        <tr>
                            <td class="text-center">{{++$i}}</td>
                            <td class="text-center">{{$row->date}}</td>
                            <td class="text-center">{{$row->medicines ?? ''}}</td>
                            <td class="text-center">{{$row->consultation?? ''}}</td>
                            <td class="text-center">
                                @if($row->images && $row->images->isNotEmpty())
                                    @foreach($row->images as $image)
                                        @if($image->type == 3)
                                             <a href="{{ asset('storage/' . $image->image) }}" class="btn btn-primary ml-4" target="_blank">
                                                   عرض الصورة
                                                </a>
                                            
                                        @endif
                                    @endforeach
                                @else
                                    
                                @endif
                            </td>

                            <td class="text-center">
                                @if($row->images && $row->images->isNotEmpty())
                                    @foreach($row->images as $image)
                                        @if($image->type == 4)
                                             <a href="{{ asset('storage/' . $image->image) }}" class="btn btn-primary ml-4" target="_blank">
                                                   عرض الصورة
                                                </a>
                                            
                                        @endif
                                    @endforeach
                                @else
                                    
                                @endif
                            </td>

                            <td class="text-center">
                                @if($row->images && $row->images->isNotEmpty())
                                    @foreach($row->images as $image)
                                        @if($image->type == 1)
                                             <a href="{{ asset('storage/' . $image->image) }}" class="btn btn-primary ml-4" target="_blank">
                                                   عرض الصورة
                                                </a>
                                            
                                        @endif
                                    @endforeach
                                @else
                                    
                                @endif
                            </td>

                            <td class="text-center">
                                @if($row->images && $row->images->isNotEmpty())
                                    @foreach($row->images as $image)
                                        @if($image->type == 2)
                                            
                                            <a href="{{ asset('storage/' . $image->image) }}" class="btn btn-primary ml-4" target="_blank">
                                                   عرض الصورة
                                                </a>
                                            
                                        @endif
                                    @endforeach
                                @else
                                   
                                @endif
                            </td>

                            <td class="text-center">
                                @if($row->images && $row->images->isNotEmpty())
                                    @foreach($row->images as $image)
                                        @if($image->type == 3)
                                            
                                                <a href="{{ asset('storage/' . $image->image) }}" class="btn btn-primary ml-4" target="_blank">
                                                   عرض الصورة
                                                </a>
                                            
                                        @endif
                                    @endforeach
                                @else
                                    
                                @endif
                            </td>

                            <td class="text-center"> <a href="{{ route('visits.edit',['id'=>$row->id] ) }}" class="btn btn-warning"> تعديل زيارة </a></td>
                        </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>

@endsection