
<h2 style="text-align: center; margin-bottom: 20px;">تشخيص الحالة</h2>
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
                                <td style="padding: 12px; text-align: right; border: 1px solid #ddd;">{{ $data->latestVisit->date }}</td>
                                <td style="text-align: right; padding: 12px; border: 1px solid #ddd;">تاريخ اخر زيارة</td>

                            </tr>

                            <tr>
                                <td style="padding: 12px; text-align: right; border: 1px solid #ddd;">{{ $data->latestVisit->consultation ??'' }}</td>
                                <td style="text-align: right; padding: 12px; border: 1px solid #ddd;">التشخيص</td>

                            </tr>

                        </tbody>
                </table>
        </div>
    </div>
