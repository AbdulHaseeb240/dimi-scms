<!DOCTYPE html>
<html lang="{{ session('app_locale', 'ENG') }}" dir="{{ session('app_locale', 'ENG') === 'ENG' ? 'ltr' : 'rtl' }}">
    <head>
        <meta charset="utf-8">
        <link href="{{ asset('assets/images/logo/scms.png') }}" rel="icon" type="image/x-icon">
        <link href="{{ asset('assets/images/logo/scms.png') }}" rel="shortcut icon" type="image/x-icon">
        <title>{{ session('app_locale', 'ENG') === 'URD' ? 'ماہانہ سمری رپورٹ' : 'Monthly Summary Report' }}</title>
    </head>

    <body style="font-family:'Alvi Nastaleeq', serif; margin:0; padding:0;">

        <div style="{{ $view_type === 'web' ? 'margin:0 100px;' : 'margin:0 20px;' }}">

            <table style="width:100%; border-collapse: collapse; text-align:center;">

                <!-- Header Image -->
                <tr>
                    <td colspan="10" style="padding:0;">
                        <!-- Header Image -->
                        <img src="{{ $view_type === 'pdf' || $view_type === 'excel'
                        ? public_path(session('app_locale') === 'URD'
                            ? 'images/report/montly-summary/header-ur.png'
                            : 'images/report/montly-summary/header-en.png')
                        : asset(session('app_locale') === 'URD'
                            ? 'images/report/montly-summary/header-ur.png'
                            : 'images/report/montly-summary/header-en.png') }}" 
                        alt="Header" style="width:100%;display:block;">
                    </td>
                </tr>

                <!-- Column Titles Row -->
                <tr>
                    <td style="padding:4px;"></td>
                    <td style="padding:4px; color:#014233; font-weight:bold;text-align:center;">
                        {{ session('app_locale') == 'URD' ? 'نام' : 'Name' }}
                    </td>
                    <td colspan="2" style="padding:4px; border-bottom: 1.5px solid black;;">{{ $responsibleName ?? '' }}</td>
                    <td colspan="2" style="padding:4px;"></td>
                    <td style="padding:4px; color:#014233; font-weight:bold;text-align:center;">
                        {{ session('app_locale') == 'URD' ? 'ذمہ داری' : 'Responsibility' }}
                    </td>
                    <td style="padding:4px; color:#014233; border-bottom: 1.5px solid black;;text-align:center">
                        {{ $responsibilty ?? ''}}
                    </td>
                    <td style="padding:4px;"></td>
                </tr>
                

                <tr>
                    <td colspan="10" style="height:20px;"></td>
                </tr>

                <!-- Info Row -->
                <tr>
                    @php $tdCount = 0; @endphp
                    {{-- Print Dynamic Hierarchy --}}
                    @if(!empty($displayHierarchyLevels))
                        @foreach($displayHierarchyLevels as $item)
                            {{-- Label --}}
                            <td style="padding:4px; color:#014233; font-weight:bold; text-align:center;">
                                {{ $item['herLevel'] }}
                            </td>
                            {{-- Value --}}
                            <td style="padding:4px; border-bottom:1.5px solid black; text-align:center;">
                                {{ $item['herLevelName'] }}
                            </td>
                            @php $tdCount += 2; @endphp
                            {{-- Start NEW ROW after every 10 TDs (5 items) --}}
                            @if($tdCount % 10 == 0)
                                </tr>
                                <tr>
                                    <td colspan="10" style="height:20px;"></td>
                                </tr>
                                <tr>
                            @endif
                        @endforeach
                    @endif
                    {{-- Department --}}
                    
                    <td style="padding:4px; color:#014233; font-weight:bold; text-align:center;">
                        {{ session('app_locale') == 'URD' ? 'شعبہ' : 'Department' }}
                    </td>
                    <td style="padding:4px; border-bottom:1.5px solid black; text-align:center;">
                        {{ $departmentName ?? '' }}
                    </td>
                    @php $tdCount += 2; @endphp
                    @if($tdCount % 10 == 0)
                        </tr>
                        <tr>
                            <td colspan="10" style="height:20px;"></td>
                        </tr>
                        <tr>
                    @endif
                    {{-- Month & Year --}}
                    <td style="padding:4px; color:#014233; font-weight:bold;text-align:center;">
                        {{ session('app_locale') == 'URD' ? 'ماہ و سن' : 'Month & Year' }}
                    </td>
                    <td style="padding:4px; color:#014233; border-bottom:1.5px solid black; text-align:center">
                        {{ session('app_locale') == 'URD' ? $year .' '. $monthName : $monthName .' '. $year }}
                    </td>
                </tr>
                <tr>
                    <td colspan="10" style="height:20px;"></td>
                </tr>

                <!-- Heading Row with Gradient -->
                <tr>
                    <td
                        style="padding:4px; font-weight:bold; color:yellow; background:#00644e;text-align:center;">
                        {{ session('app_locale') == 'URD' ? 'نمبر شمار' : 'Sr.No' }}
                    </td>

                    <td colspan="3"
                        style="padding:4px; font-weight:bold; color:yellow; background:#00644e;text-align:center;width:30%">
                        {{ session('app_locale') == 'URD' ? 'کام' : 'Task' }}
                    </td>

                    <td style="padding:4px; font-weight:bold; color:yellow; background:#00644e;text-align:center;">
                        {{ session('app_locale') == 'URD' ? 'ہدف' : 'Target' }}
                    </td>

                    <td style="padding:4px; font-weight:bold; color:yellow; background:#00644e;text-align:center;">
                        {{ session('app_locale') == 'URD' ? 'پیشگی تعداد' : 'Advance Entry' }}
                    </td>

                    <td style="padding:4px; font-weight:bold; color:yellow; background:#00644e;text-align:center;">
                        {{ session('app_locale') == 'URD' ? 'تبدیلی' : 'Alteration' }}
                    </td>

                    <td style="padding:4px; font-weight:bold; color:yellow; background:#00644e;text-align:center;">
                        {{ session('app_locale') == 'URD' ? 'کارکردگی' : 'Performance' }}
                    </td>

                    <td style="padding:4px; font-weight:bold; color:yellow; background:#00644e;text-align:center;">
                        {{ session('app_locale') == 'URD' ? 'کل نمبر' : 'Total Number' }}
                    </td>

                    <td
                        style="padding:4px; font-weight:bold; color:yellow; background:#00644e;text-align:center;">
                        {{ session('app_locale') == 'URD' ? 'حاصل کردہ نمبر' : 'Obtained Number' }}
                    </td>
                </tr>


                <!-- Report Submission Rows -->
                @forelse($report_submision_data as $item)
                    <tr>
                        <td style="padding:4px; color:#014233; border:1px solid #00644e; text-align:center">
                            {{ $loop->iteration }}
                        </td>

                        @if($item->jadwal_type == 1)
                            <td colspan="3" style="padding:4px; color:#014233; border:1px solid #00644e; text-align:center">
                                {{ session('app_locale') == 'URD' ? 'پیشگی جدول کب جمع کروایا۔' : 'When was the advance schedule submitted?' }}
                            </td>
                            <td style="padding:4px; color:#014233; border:1px solid #00644e; text-align:center">
                                {{ $item->day_to }}
                            </td>
                        @elseif($item->jadwal_type == 2)
                            <td colspan="3" style="padding:4px; color:#014233; border:1px solid #00644e; text-align:center">
                                {{ session('app_locale') == 'URD' ? 'عملی جدول کب جمع کروایا۔' : 'When was the practical schedule submitted?' }}
                            </td>
                            <td style="padding:4px; color:#014233; border:1px solid #00644e; text-align:center">
                                {{ $item->day_to }}
                            </td>
                        @else
                            <td colspan="4" style="padding:4px; color:#014233; border:1px solid #00644e; text-align:center">
                                دیگر کام
                            </td>
                        @endif

                        <td style="padding:4px; color:#014233; border:1px solid #00644e; text-align:center"></td>

                        <td style="padding:4px; color:#014233; border:1px solid #00644e; text-align:center"></td>

                        <td style="padding:4px; color:#014233; border:1px solid #00644e; text-align:center">
                            {{ $item->submission_date ?? '-' }}
                        </td>

                        <td style="padding:4px; color:#014233; border:1px solid #00644e; text-align:center">
                            {{ $item->total_number ?? 0 }}
                        </td>

                        <td style="padding:4px; color:#014233; border:1px solid #00644e; text-align:center">
                            {{ $item->user_number ?? 0 }}
                        </td>
                    </tr>

                @empty
                    <tr>
                        <td colspan="10" style="padding:4px; color:#014233; border:1px solid #00644e;text-align:center">کوئی
                            ریکارڈ موجود
                            نہیں</td>
                    </tr>
                @endforelse

                <!-- Task Report Rows -->
                @foreach($taskReport as $task)
                    <tr>
                        <td style="padding:4px; color:#014233; border:1px solid #00644e; text-align:center">
                            {{ $loop->iteration + $report_submision_data->count() }}
                        </td>

                        <td colspan="3" style="padding:4px; color:#014233; border:1px solid #00644e; text-align:center">
                            {{ $task->heading }}
                        </td>

                        <td style="padding:4px; color:#014233; border:1px solid #00644e; text-align:center">
                            @if($task->reply_option == 3)
                                {{ $task->target_comparison_feild ?? 0 }}
                            @else
                                {{ $task->target ?? 0 }}
                            @endif
                        </td>

                        <td style="padding:4px; color:#014233; border:1px solid #00644e; text-align:center">
                            {{ $task->advance_jadwal_count }}
                        </td>

                        <td style="padding:4px; color:#014233; border:1px solid #00644e; text-align:center">
                            {{ $task->task_change }}
                        </td>

                        <td style="padding:4px; color:#014233; border:1px solid #00644e; text-align:center">
                            {{ $task->performance ?? 0 }}
                        </td>

                        <td style="padding:4px; color:#014233; border:1px solid #00644e; text-align:center">
                            {{ $task->task_total_number ?? 0 }}
                        </td>

                        <td style="padding:4px; color:#014233; border:1px solid #00644e; text-align:center">
                            {{ $task->user_obtain_number ?? 0 }}
                        </td>
                    </tr>

                @endforeach

                <!-- Summary Row -->
                @php
                    $totalUserNumber = $report_submision_data->sum('user_number') + $taskReport->sum('user_obtain_number');
                    $totalNumber = $report_submision_data->sum('total_number') + $taskReport->sum('task_total_number');
                    $overallPerformance = $totalNumber > 0 ? round($totalUserNumber / $totalNumber * 100, 0) : 0;
                    $locale = session('app_locale', 'ENG');
                    if ($overallPerformance > 80) {
                        $gradeImage = $locale === 'URD' ? 'mumtaz.png' : 'excellent.png';
                    } elseif ($overallPerformance >= 70) {
                        $gradeImage = $locale === 'URD' ? 'bahtar.png' : 'better.png';
                    } elseif ($overallPerformance >= 60) {
                        $gradeImage = $locale === 'URD' ? 'munasib.png' : 'appropriate.png';
                    } else {
                        $gradeImage = $locale === 'URD' ? 'kmzor.png' : 'weak.png';
                    }
                @endphp
                <tr>
                    <td colspan="4" style="padding:4px; color:#014233; border:1px solid #00644e; text-align:center">
                        <b>{{ session('app_locale') == 'URD' ? 'مجموعی کیفیت' : 'Overall Performance' }}</b>
                    </td>

                    <td colspan="4" style="padding:4px; border:1px solid #00644e;"></td>

                    <td style="padding:4px; color:#014233; border:1px solid #00644e; text-align:center">
                        <b>{{ $totalNumber }}</b>
                    </td>

                    <td style="padding:4px; color:#014233; border:1px solid #00644e; text-align:center">
                        <b>{{ $totalUserNumber }}</b>
                    </td>
                </tr>
                <tr>
                    <td colspan="8" style="padding:4px; border:1px solid #00644e;"></td>

                    <td style="padding:4px; color:#014233; border:1px solid #00644e; text-align:center">
                        {{ session('app_locale') == 'URD' ? 'فیصد' : 'Percentage' }}
                    </td>

                    <td style="padding:4px; color:#014233; border:1px solid #00644e; text-align:center">
                        <b>{{ $overallPerformance }}%</b>
                    </td>
                </tr>
                <tr>
                    <td colspan="10" style="height:20px;"></td>
                </tr>
                <!-- Rating Row -->
                <tr>
                    <td colspan="4"
                        style="padding:4px; font-weight:bold; color:yellow; background:#00644e; text-align:center; width:40%;">
                        {{ session('app_locale') == 'URD' ? 'گریڈنگ کا معیار' : 'Grading Criteria' }}
                    </td>
                    <td colspan="2"></td>
                    <td colspan="4"
                        style="padding:4px; font-weight:bold; color:yellow; background:#00644e; text-align:center;width:40%">
                        {{ session('app_locale') == 'URD' ? 'نگران کے تاثرات' : 'Supervisor feedback' }}
                    </td>
                </tr>
                <!-- Grading details -->
                <tr>
                    <td colspan="3" style="padding:4px; color:#014233; border:1px solid #00644e;text-align:center">
                        {{ session('app_locale') == 'URD' ? '80% سے زائد' : 'More than 80%' }}
                    </td>
                    <td style="padding:4px; color:#014233; border:1px solid #00644e;text-align:center">
                        {{ session('app_locale') == 'URD' ? 'ممتاز' : 'Excellent' }}
                    </td>
                   
                    <td rowspan="3" colspan="2" style="padding:4px; text-align:center;"><img
                        src="{{ $view_type === 'pdf' || $view_type === 'excel' 
                            ? public_path('images/report/montly-summary/' . $gradeImage) 
                            : asset('images/report/montly-summary/' . $gradeImage) }}"
                        alt="Grade"
                        style="width:100px; height:100px; display:block; margin:auto;">
                    </td>
                    <td colspan="4" style="padding:4px; border:1px solid #00644e;"></td>
                </tr>
                <tr>
                    <td colspan="3" style="padding:4px; color:#014233; border:1px solid #00644e;text-align:center">79% —
                        70%</td>
                    <td style="padding:4px; color:#014233; border:1px solid #00644e;text-align:center">
                        {{ session('app_locale') == 'URD' ? 'بہتر' : 'Better' }}
                    </td>
                    <td colspan="4" rowspan="2" style="text-align:center;"></td>
                </tr>
                <tr>
                    <td colspan="3" style="padding:4px; color:#014233; border:1px solid #00644e;text-align:center">69% —
                        60%</td>
                    <td style="padding:4px; color:#014233; border:1px solid #00644e;text-align:center">
                        {{ session('app_locale') == 'URD' ? 'مناسب' : 'Appropriate' }}
                    </td>
                </tr>
                <tr>
                    <td colspan="3" style="padding:4px; color:#014233; border:1px solid #00644e;text-align:center">
                        {{ session('app_locale') == 'URD' ? '59% سے کم' : 'Less than 59%' }}
                    </td>
                    <td style="padding:4px; color:#014233; border:1px solid #00644e;text-align:center">
                        {{ session('app_locale') == 'URD' ? 'کمزور' : 'Weak' }}
                    </td>
                    <td colspan="2" style="text-align:center;">مجلس جدول ({{ $clientName }})</td>
                </tr> 
                <tr>
                    <td colspan="10" style="height:20px;"></td>
                </tr>
                <!-- Footer Notes -->
                <tr>
                    <td colspan="10"
                        style="padding:4px; font-weight:bold; color:yellow; background:#00644e;text-align:center; border-bottom-left-radius:{{ session('app_locale') == 'URD' ? '20px' : '0' }}; border-bottom-right-radius:{{ session('app_locale') == 'URD' ? '20px' : '0' }};">
                        {{ session('app_locale') == 'URD' ? 'حقیقی کارکردگی وہ ہے جس سے اسلامی بھائیوں میں عمل کا جذبہ پیدا ہو اور آخرت کی برکتیں ملیں(فرمانِ امیرِ اہلسنت دامت برکاتہم العالیہ)' : 'True performance is that which inspires the spirit of action among the Islamic brothers and brings the blessings of the Hereafter (دامت برکاتہم العالیہ Statement of Ameer-e-Ahlesunnat) ' }}
                    </td>
                </tr>


            </table>
        </div>

    </body>

</html>