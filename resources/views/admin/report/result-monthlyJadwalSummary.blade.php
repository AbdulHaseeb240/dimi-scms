<!DOCTYPE html>
<html lang="{{ session('app_locale', 'ENG') }}" dir="{{ session('app_locale', 'ENG') === 'URD' ? 'ltr' : 'rtl' }}">

    <head>
        <meta charset="utf-8">
        <title> {{ session('app_locale', 'ENG') === 'URD' ? 'ماہانہ سمری رپورٹ' : 'Monthly Summary Report' }}</title>
        <link rel="icon" type="image/png" href="{{ asset('assets/images/logo/scms.png') }}">
        <link rel="shortcut icon" type="image/png" href="{{ asset('assets/images/logo/scms.png') }}">

        <style>
            body {
                font-family: 'Alvi Nastaleeq', serif;
            }

            table {
                width: 100%;
                border-collapse: collapse;
                text-align: center;
            }

            td {
                padding: 4px;
                color: #014233;
            }

            .header-img {
                width: 100%;
            }

            .radius-tl {
                border-top-left-radius: 20px;
            }

            .radius-bl {
                border-bottom-left-radius: 20px;
            }

            .radius-br {
                border-bottom-right-radius: 20px;
            }

            .green-head {
                background: linear-gradient(#000000 0%, #00644e 100%);
                color: yellow;
                font-weight: bold;
            }

            .border {
                border: 1px solid #00644e;
            }

            .center {
                text-align: center;
            }

            .container {
                margin: 0 100px;
            }
        </style>
    </head>

    <body>

        <div class="container">
            <table>
                <tbody>

                    <!-- Header Image -->
                    <tr>
                        <td colspan="10">
                            <img src="{{ session('app_locale', 'ENG') === 'URD' ? asset('images\report\montly-summary\header-ur.png') : asset('images\report\montly-summary\header-en.png') }}"
                                alt="Header" class="header-img">
                        </td>
                    </tr>

                    <!-- Row -->
                    <tr>
                        <td></td>
                        <td class="border">
                            {{ session('app_locale') == 'URD' ? 'ڈسٹرکٹ ذمہ دار' : 'District In-Charge' }}
                        </td>
                        <td><b>{{ session('app_locale') == 'URD' ? 'ذمہ داری' : 'Responsibility' }}</b></td>
                        <td colspan="3"></td>
                        <td colspan="2" class="border"></td>
                        <td><b>{{ session('app_locale') == 'URD' ? 'نام' : 'Name' }}</b></td>
                        <td></td>
                    </tr>


                    <tr>
                        <td colspan="10"></td>
                    </tr>

                    <!-- Info Row -->
                    <tr>
                        <td class="border">
                            {{ \Carbon\Carbon::now()->format(session('app_locale') == 'URD' ? 'F، Y' : 'F, Y') }}
                        </td>
                        <td><b>{{ session('app_locale') == 'URD' ? 'ماہ و سن' : 'Month & Year' }}</b></td>
                        <td colspan="2"></td>
                        <td class="border">
                            {{ session('app_locale') == 'URD' ? 'مجلس فیضانِ مرشد' : 'Majlis Faizan-e-Murshid' }}
                        </td>
                        <td><b>{{ session('app_locale') == 'URD' ? 'شعبہ' : 'Department' }}</b></td>
                        <td class="border">
                            {{ session('app_locale') == 'URD' ? 'حیدرآباد ڈویژن' : 'Hyderabad Division' }}
                        </td>
                        <td><b>{{ session('app_locale') == 'URD' ? 'ڈویژن' : 'Division' }}</b></td>
                        <td class="border">{{ session('app_locale') == 'URD' ? 'انٹیرئیر سندھ' : 'Interior Sindh' }}
                        </td>
                        <td><b>{{ session('app_locale') == 'URD' ? 'صوبہ' : 'Province' }}</b></td>
                    </tr>


                    <tr>
                        <td colspan="10" style="height:20px"></td>
                    </tr>

                    <!-- Heading Row -->
                    <!-- Heading Row -->
                    <tr>
                        <td class="green-head {{ session('app_locale') == 'URD' ? 'radius-tl' : '' }}">
                            {{ session('app_locale') == 'URD' ? 'حاصل کردہ نمبر' : 'Obtained Number' }}
                        </td>
                        <td class="green-head">{{ session('app_locale') == 'URD' ? 'کل نمبر' : 'Total Number' }}</td>
                        <td class="green-head">{{ session('app_locale') == 'URD' ? 'کارکردگی' : 'Performance' }}</td>
                        <td class="green-head">{{ session('app_locale') == 'URD' ? 'تبدیلی' : 'Alteration' }}</td>
                        <td class="green-head">{{ session('app_locale') == 'URD' ? 'پیشگی تعداد' : 'Advance Entry' }}
                        </td>
                        <td class="green-head">{{ session('app_locale') == 'URD' ? 'ہدف' : 'Target' }}</td>
                        <td class="green-head" colspan="3">{{ session('app_locale') == 'URD' ? 'کام' : 'Task' }}</td>
                        <td class="green-head {{ session('app_locale') == 'URD' ? 'radius-br' : '' }}">
                            {{ session('app_locale') == 'URD' ? 'نمبر شمار' : 'Sr.No' }}
                        </td>
                    </tr>


                    <!-- Dynamic Data Rows -->
                    @forelse($report_submision_data as $item)
                        <tr>
                            <td class="border">{{ $item->user_number ?? 0 }}</td>
                            <td class="border">{{ $item->total_number ?? 0 }}</td>
                            <td class="border">{{ $item->submission_date ?? '-' }}</td>
                            <td class="border"></td>
                            <td class="border"></td>

                            @if($item->jadwal_type == 1)
                                <td class="border">{{  $item->day_to }}</td>
                                <td class="border" colspan="3">  {{ session('app_locale') == 'URD' ? 'پیشگی جدول کب جمع کروایا۔' : '?When was the advance schedule submitted' }}</td>
                            @elseif($item->jadwal_type == 2)
                                <td class="border">{{  $item->day_to }}</td>
                                <td class="border" colspan="3">     {{ session('app_locale') == 'URD' ? 'عملی جدول کب جمع کروایا۔' : '?When was the practical schedule submitted' }}</td>
                            @else
                                <td class="border" colspan="4">دیگر کام</td>
                            @endif

                            <td class="border">{{ $loop->iteration }}</td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="10" class="border">کوئی ریکارڈ موجود نہیں</td>
                        </tr>
                    @endforelse
                    @foreach($taskReport as $task)
                        <tr>
                            <td class="border">{{ $task->user_obtain_number ?? 0 }}</td>
                            <td class="border">{{ $task->task_total_number ?? 0}}</td>
                            <td class="border">{{ $task->performance ?? 0}}</td>
                            <td class="border">{{ $task->task_change }}</td>
                            <td class="border">{{ $task->advance_jadwal_count }}</td>
                            <td class="border">
                                @if($task->reply_option == 3)
                                    {{ $task->target_comparison_feild ?? 0 }}
                                @else
                                    {{ $task->target ?? 0 }}
                                @endif
                            </td>
                            <td class="border" colspan="3">{{ $task->heading }}</td>
                            <td class="border">{{ $loop->iteration + $report_submision_data->count() }}</td>
                        </tr>
                    @endforeach
                    <!-- Summary Row Example -->
                    @php
                        $totalUserNumber = $report_submision_data->sum('user_number') + $taskReport->sum('user_obtain_number');
                        $totalNumber = $report_submision_data->sum('total_number') + $taskReport->sum('task_total_number');
                        $overallPerformance = $totalNumber > 0 ? round($totalUserNumber / $totalNumber * 100, 0) : 0;
                        $locale = session('app_locale', 'ENG'); // ENG or URD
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
                        <td class="border"><b>{{ $totalUserNumber }}</b></td>
                        <td class="border"><b>{{ $totalNumber }}</b></td>
                        <td class="border"></td>
                        <td class="border"></td>
                        <td class="border"></td>
                        <td class="border"></td>
                        <td colspan="4" class="border">
                            <b>{{ session('app_locale') == 'URD' ? 'مجموعی کیفیت' : 'Overall Performance' }}</b>
                        </td>
                    </tr>
                    <tr>
                        <td class="border">
                            <b>{{ $overallPerformance}}%</b>
                        </td>
                        <td class="border">{{ session('app_locale') == 'URD' ? 'فیصد' : 'Percentage' }}</td>
                        <td colspan="8" class="border"></td>
                    </tr>
                    <tr>
                        <td colspan="10" style="height:20px"></td>
                    </tr>
                    <!-- Rating Table -->
                    <tr>
                        <td class="green-head {{ session('app_locale') == 'URD' ? 'radius-tl' : '' }}" colspan="3">
                            {{ session('app_locale') == 'URD' ? 'گریڈنگ کا معیار' : 'Grading Criteria' }}
                        </td>
                        <td colspan="3" rowspan="3">
                            <img src="{{ asset('images\report\montly-summary/' . $gradeImage) }}" alt="Grade"
                                style="width:100px;height:100px;">
                        </td>
                        <td class="green-head" colspan="4">
                            {{ session('app_locale') == 'URD' ? 'نگران کے تاثرات ' : 'Supervisor feedback		' }}</td>
                    </tr>
                    <tr>
                        <td class="border" colspan="2">
                            {{ session('app_locale') == 'URD' ? '80% سے زائد' : 'More than 80%' }}</td>
                        <td class="border"> {{ session('app_locale') == 'URD' ? 'ممتاز' : 'Excellent' }}</td>
                        <td class="border" colspan="4"></td>
                    </tr>
                    <tr>
                        <td class="border" colspan="2">79% — 70%</td>
                        <td class="border"> {{ session('app_locale') == 'URD' ? 'بہتر' : 'Better' }}</td>
                        <td class="border" colspan="4"></td>
                    </tr>
                    <tr>
                        <td class="border" colspan="2">69% — 60%</td>
                        <td class="border"> {{ session('app_locale') == 'URD' ? 'مناسب' : 'Appropriate' }}</td>
                        <td colspan="3" rowspan="2" class="center">مجلس جدول ({{ $clientName }})</td>
                    </tr>
                    <tr>
                        <td class="border" colspan="2">
                            {{ session('app_locale') == 'URD' ? '59% سے کم' : 'Less than 59%' }}</td>
                        <td class="border">{{ session('app_locale') == 'URD' ? 'کمزور' : 'Weak' }}</td>
                    </tr>
                    <tr>
                        <td class="green-head {{ session('app_locale') == 'URD' ? 'radius-bl radius-br' : '' }}"
                            colspan="10">
                            {{ session('app_locale') == 'URD' ? 'حقیقی کارکردگی وہ ہے جس سے اسلامی بھائیوں میں عمل کا جذبہ پیدا ہو اور آخرت کی برکتیں ملیں۔' : '(دامت برکاتہم العالیہ Statement of Ameer-e-Ahlesunnat)True performance is that which inspires the spirit of action among the Islamic brothers and brings the blessings of the Hereafter' }}
                        </td>
                    </tr>
                </tbody>
            </table>
        </div>

        <div style="text-align:center;margin:30px 0;font-size:14px;">
            {{ \Carbon\Carbon::now()->format('d/m/Y : h:i:s A') }} | Page 1 of 1
        </div>
    </body>

</html>