<!DOCTYPE html>
<html lang="{{ session('app_locale', 'ENG') }}" dir="{{ session('app_locale', 'ENG') === 'URD' ? 'ltr' : 'rtl' }}">

    <head>
        <title> {{ session('app_locale', 'ENG') === 'URD' ? 'ماہانہ جدول رپورٹ' : 'Monthly Jadwal Report' }}</title>
        <meta charset="utf-8">

        <style type="text/css">
            body,
            div,
            table,
            thead,
            tbody,
            tfoot,
            tr,
            th,
            td,
            p {
                direction:
                    {{ session('app_locale', 'ENG') === 'URD' ? 'ltr' : 'rtl' }}
                ;
            }

            * {
                text-align: center;
            }

            body {
                padding: 5px;
            }

            table {
                width: 100%;
            }

            .report-font {
                font-family: 'Alvi Nastaleeq', sans-serif;
                font-size: 14px;
                color: #000000;
            }
        </style>
    </head>

    <body>
        @php
            use Carbon\Carbon;
        @endphp
        <table cellspacing="0" border="0" class="auto-rowspans">
            <colgroup width="14"></colgroup>
            <colgroup width="14"></colgroup>
            <colgroup width="67"></colgroup>
            <colgroup width="70"></colgroup>
            <colgroup span="2" width="37"></colgroup>
            <colgroup width="66"></colgroup>
            <colgroup width="55"></colgroup>
            <colgroup span="2" width="21"></colgroup>
            <colgroup width="40"></colgroup>
            <colgroup width="21"></colgroup>
            <colgroup width="40"></colgroup>
            <colgroup width="22"></colgroup>
            <colgroup width="55"></colgroup>
            <colgroup width="50"></colgroup>
            <colgroup width="33"></colgroup>
            <colgroup width="8"></colgroup>
            <colgroup width="20"></colgroup>
            <colgroup width="39"></colgroup>
            <colgroup width="30"></colgroup>
            <colgroup width="37"></colgroup>
            <colgroup width="22"></colgroup>
            <colgroup width="108"></colgroup>
            <colgroup width="46"></colgroup>
            <colgroup width="66"></colgroup>
            <colgroup width="40"></colgroup>
            <colgroup width="46"></colgroup>
            <tr>
                <td height="38" align="left" valign="middle">
                    <font color="#000000"><br></font>
                </td>
                <td style="border-top: 3px solid #8C76F0; border-left: 3px solid #8C76F0; border-right: 3px solid #8C76F0"
                    colspan="27" align="center" valign="middle" bgcolor="#F8F8FF">
                    <font face="Al_Mushaf" size="4" color="#000000">
                        اَلْحَمْدُ لِلّٰہِ رَبِّ العٰلَمِیْنَ وَالصَّلٰوۃُ وَالسَّلَامُ عَلٰی سَیِّدِ الْمُرْسَلِیْنَ
                        اَمَّا بَعْدُ فَاَعُوْذُ بِاللہِ مِنَ الشَّیْطٰنِ الرَّجِیْمِ ط بِسْمِ اللہِ الرَّحْمٰنِ
                        الرَّحِیْمِ ط
                    </font>
                </td>
            </tr>
            <tr>
                <td height="35" align="left" valign="middle">
                    <font color="#000000"><br></font>
                </td>
                <td style="border-left: 3px solid #8C76F0; border-right: 3px solid #8C76F0" colspan="27" align="center"
                    valign="middle" bgcolor="#F8F8FF">
                    <font face="Alvi Nastaleeq" size="4" color="#000000">
                        {{ session('app_locale', 'ENG') === 'URD' ?
    'فرمانِ امیرِ اہلسنّت دامت برکاتہم العالیہ: "جو یہ چاہتا ہے کہ میں اُس سے محبت کروں تو اُسے چاہئے کہ دعوتِ اسلامی کا مدنی کام کرے"۔' :
    'Command of Amir-e-Ahl-e-Sunnat (May his blessings be exalted): Whoever wants me to love him should work for the cause of Islamic invitation' }}
                    </font>
                </td>
            </tr>
            <tr>
                <td height="58" align="left" valign="middle">
                    <font color="#000000"><br></font>
                </td>
                <td class="bg-primary" style="border-left: 3px solid #8C76F0; border-right: 3px solid #8C76F0;"
                    colspan="27" align="center" valign="middle" bgcolor="#7A68E0">
                    <font face="UL Sajid Heading" size="5" color="#FFFFFF">
                        {{ session('app_locale', 'ENG') === 'URD' ? 'ماہانہ جدول فارمیٹ' : 'Monthly Jadwal Format' }}
                    </font>
                </td>
            </tr>
            <tr>
                <td height="30" align="left" valign="middle">
                    <font color="#000000"><br></font>
                </td>
                <td style="border-top: 2px solid #8C76F0; border-left: 3px solid #8C76F0;" align="left" valign="middle"
                    bgcolor="#F0E8FF">
                    <font face="Alvi Nastaleeq" color="#000000">
                        {{ date('F, Y', mktime(0, 0, 0, $month, 1, $year)) }}
                    </font>
                </td>
                <td style="border-top: 2px solid #8C76F0; border-left: 1px solid #000000;" align="center"
                    valign="middle" bgcolor="#F0E8FF">
                    <font face="Alvi Nastaleeq" color="#000000">
                        {{ session('app_locale', 'ENG') === 'URD' ? 'عیسوی ماہ وسن' : 'Gregorian Month & Year' }}
                    </font>
                </td>
                <td style="border-top: 2px solid #8C76F0; border-left: 1px solid #000000;" colspan="2" align="center"
                    valign="middle" bgcolor="#F0E8FF">
                    <font face="Alvi Nastaleeq" color="#000000">
                        @php
                            $beg = $profileApi['data']['user_profile']['begTime'];
                            $end = $profileApi['data']['user_profile']['endTime'];
                        @endphp

                        @if($beg && $end)
                            {{ Carbon::parse($beg)->format('h:i A') }} to {{ Carbon::parse($end)->format('h:i A') }}
                        @elseif($beg)
                            {{ Carbon::parse($beg)->format('h:i A') }}
                        @elseif($end)
                            {{ Carbon::parse($end)->format('h:i A') }}
                        @endif
                    </font>
                </td>
                <td style="border-top: 2px solid #8C76F0; border-left: 1px solid #000000;" colspan="" align="center"
                    valign="middle" bgcolor="#F0E8FF">
                    <font face="Alvi Nastaleeq" color="#000000">
                        {{ session('app_locale', 'ENG') === 'URD' ? 'اجارہ وقت' : 'Working Hours' }}
                    </font>
                </td>
                <td style="border-top: 2px solid #8C76F0; border-left: 1px solid #000000;" colspan="" align="center"
                    valign="middle" bgcolor="#F0E8FF">
                    <font face="Alvi Nastaleeq" color="#000000">
                        @if (!is_null($profileApi['data']['user_profile']['time']))
                                            {{ $profileApi['data']['user_profile']['time'] == '1' ?
                            (session('app_locale', 'ENG') === 'URD' ? 'کل وقتی' : 'Full Time') :
                            (session('app_locale', 'ENG') === 'URD' ? 'جزوقتی' : 'Part Time') }}
                        @endif
                    </font>
                </td>
                <td style="border-top: 2px solid #8C76F0; border-left: 1px solid #000000;" colspan="" align="center"
                    valign="middle" bgcolor="#F0E8FF">
                    <font face="Alvi Nastaleeq" color="#000000">
                        {{ session('app_locale', 'ENG') === 'URD' ? 'کل وقتی/ جز وقتی' : 'Full Time / Part Time' }}
                    </font>
                </td>
                <td style="border-top: 2px solid #8C76F0; border-left: 1px solid #000000;" colspan="3" align="center"
                    valign="middle" bgcolor="#F0E8FF">
                    <font face="Alvi Nastaleeq" color="#000000">
                        @if (!is_null($profileApi['data']['user_profile']['employee_at_dawateislami']))
                                            {{ $profileApi['data']['user_profile']['employee_at_dawateislami'] == 'Yes' ?
                            (session('app_locale', 'ENG') === 'URD' ? 'اجیر' : 'Employee') :
                            (session('app_locale', 'ENG') === 'URD' ? 'غیر اجیر' : 'Non-Employee') }}
                        @endif
                    </font>
                </td>
                <td style="border-top: 2px solid #8C76F0; border-left: 1px solid #000000;" colspan="4" align="center"
                    valign="middle" bgcolor="#F0E8FF">
                    <font face="Alvi Nastaleeq" color="#000000">
                        {{ session('app_locale', 'ENG') === 'URD' ? 'اجیر / غیر اجیر' : 'Employee / Non-Employee' }}
                    </font>
                </td>
                <td style="border-top: 2px solid #8C76F0; border-left: 1px solid #000000;" colspan="4" align="center"
                    valign="middle" bgcolor="#F0E8FF" sdval="122346679" sdnum="1033;">
                    <font face="Alvi Nastaleeq" color="#000000">{{ $profileApi['data']['phone'] ?? '' }}</font>
                </td>
                <td style="border-top: 2px solid #8C76F0; border-left: 1px solid #000000;" colspan="4" align="center"
                    valign="middle" bgcolor="#F0E8FF">
                    <font face="Alvi Nastaleeq" color="#000000">
                        {{ session('app_locale', 'ENG') === 'URD' ? 'فون نمبر برائے رابطہ' : 'Contact Phone Number' }}
                    </font>
                </td>
                <td style="border-top: 2px solid #8C76F0; border-left: 1px solid #000000;" colspan="3" align="center"
                    valign="middle" bgcolor="#F0E8FF">
                    <font face="Alvi Nastaleeq" color="#000000">
                        {{ session('app_locale', 'ENG') === 'URD'
    ? ($profileApi['data']['urduName'] . ' ' . ($profileApi['data']['urduFatherName'] ?? ''))
    : ($profileApi['data']['name'] . ' ' . ($profileApi['data']['fatherName'] ?? '')) 
                    }}
                    </font>
                </td>
                <td style="border-top: 2px solid #8C76F0; border-left: 1px solid #000000; border-right: 3px solid #8C76F0"
                    colspan="2" align="center" valign="middle" bgcolor="#F0E8FF">
                    <font face="Alvi Nastaleeq" color="#000000">
                        {{ session('app_locale', 'ENG') === 'URD' ? 'نام مع ولدیت' : 'Name with Paternity' }}
                    </font>
                </td>
            </tr>
            <tr>
                <td height="28" align="left" valign="middle">
                    <font color="#000000"><br></font>
                </td>
                <td style="border-top: 1px solid #000000; border-left: 3px solid #000000;" align="center"
                    valign="middle" bgcolor="#F0E8FF">
                    <font face="Alvi Nastaleeq" color="#000000"></font>
                </td>
                <td style="border-top: 1px solid #000000; border-left: 1px solid #000000;" align="center"
                    valign="middle" bgcolor="#F0E8FF">
                    <font face="Alvi Nastaleeq" color="#000000">
                        {{ session('app_locale', 'ENG') === 'URD' ? 'ذیلی حلقہ' : 'Sub-circle' }}
                    </font>
                </td>
                <td style="border-top: 1px solid #000000; border-left: 1px solid #000000;" align="center"
                    valign="middle" bgcolor="#F0E8FF">
                    <font face="Alvi Nastaleeq" color="#000000"></font>
                </td>
                <td style="border-top: 1px solid #000000; border-left: 1px solid #000000;" align="center"
                    valign="middle" bgcolor="#F0E8FF">
                    <font face="Alvi Nastaleeq" color="#000000">
                        {{ session('app_locale', 'ENG') === 'URD' ? 'وارڈ/ سب سیکٹر' : 'Ward/Sub Sector' }}
                    </font>
                </td>
                <td style="border-top: 1px solid #000000; border-left: 1px solid #000000;" align="center"
                    valign="middle" bgcolor="#F0E8FF">
                    <font face="Alvi Nastaleeq" color="#000000"></font>
                </td>
                <td style="border-top: 1px solid #000000; border-left: 1px solid #000000;" align="center"
                    valign="middle" bgcolor="#F0E8FF">
                    <font face="Alvi Nastaleeq" color="#000000">
                        {{ session('app_locale', 'ENG') === 'URD' ? 'یوسی/ سیکٹر' : 'UC/Sector' }}
                    </font>
                </td>
                <td style="border-top: 1px solid #000000; border-left: 1px solid #000000;" colspan="2" align="center"
                    valign="middle" bgcolor="#F0E8FF">
                    <font face="Alvi Nastaleeq" color="#000000"></font>
                </td>
                <td style="border-top: 1px solid #000000; border-left: 1px solid #000000;" colspan="2" align="center"
                    valign="middle" bgcolor="#F0E8FF">
                    <font face="Alvi Nastaleeq" color="#000000">
                        {{ session('app_locale', 'ENG') === 'URD' ? 'تحصیل ٹاون' : 'Tehsil Town' }}
                    </font>
                </td>
                <td style="border-top: 1px solid #000000; border-left: 1px solid #000000;" colspan="3" align="center"
                    valign="middle" bgcolor="#F0E8FF">
                    <font face="Alvi Nastaleeq" color="#000000"></font>
                </td>
                <td style="border-top: 1px solid #000000; border-left: 1px solid #000000;" colspan="2" align="center"
                    valign="middle" bgcolor="#F0E8FF">
                    <font face="Alvi Nastaleeq" color="#000000">
                        {{ session('app_locale', 'ENG') === 'URD' ? 'ڈسٹرکٹ' : 'District' }}
                    </font>
                </td>
                <td style="border-top: 1px solid #000000; border-left: 1px solid #000000;" colspan="4" align="center"
                    valign="middle" bgcolor="#F0E8FF">
                    <font face="Alvi Nastaleeq" color="#000000"></font>
                </td>
                <td style="border-top: 1px solid #000000; border-left: 1px solid #000000;" colspan="2" align="center"
                    valign="middle" bgcolor="#F0E8FF">
                    <font face="Alvi Nastaleeq" color="#000000">
                        {{ session('app_locale', 'ENG') === 'URD' ? 'ڈویژن' : 'Division' }}
                    </font>
                </td>
                <td style="border-top: 1px solid #000000; border-left: 1px solid #000000;" colspan="2" align="center"
                    valign="middle" bgcolor="#F0E8FF">
                    <font face="Alvi Nastaleeq" color="#000000"></font>
                </td>
                <td style="border-top: 1px solid #000000; border-left: 1px solid #000000;" align="center"
                    valign="middle" bgcolor="#F0E8FF">
                    <font face="Alvi Nastaleeq" color="#000000">
                        {{ session('app_locale', 'ENG') === 'URD' ? 'صوبہ' : 'Province' }}
                    </font>
                </td>
                <td style="border-top: 1px solid #000000; border-left: 1px solid #000000;" colspan="2" align="center"
                    valign="middle" bgcolor="#F0E8FF">
                    <font face="Alvi Nastaleeq" color="#000000"></font>
                </td>
                <td style="border-top: 1px solid #000000; border-left: 1px solid #000000; border-right: 3px solid #000000"
                    align="center" valign="middle" bgcolor="#F0E8FF">
                    <font face="Alvi Nastaleeq" color="#000000">
                        {{ session('app_locale', 'ENG') === 'URD' ? 'شعبہ' : 'Department' }}
                    </font>
                </td>
            </tr>
            <tr>
                <td height="60" align="center" valign="middle">
                    <font size="3" color="#000000"><br></font>
                </td>
                <td style="border-top: 3px solid #8C76F0; border-left: 3px solid #8C76F0;" colspan="" align="center"
                    valign="middle" bgcolor="#7A68E0">
                    <font face="Alvi Nastaleeq" size="3" color="#FFFFFF">
                        {{ session('app_locale', 'ENG') === 'URD' ? 'کل اخراجات' : 'Total Expenses' }}
                    </font>
                </td>
                <td style="border-top: 3px solid #8C76F0; border-left: 1px solid #000000;" colspan="2" align="center"
                    valign="middle" bgcolor="#7A68E0">
                    <font face="Alvi Nastaleeq" size="3" color="#FFFFFF">
                        {{ session('app_locale', 'ENG') === 'URD' ? 'کلومیٹر/کرایہ' : 'Kilometer/Rent' }}
                    </font>
                </td>
                <td style="border-top: 3px solid #8C76F0; border-left: 1px solid #000000;" align="center"
                    valign="middle" bgcolor="#7A68E0">
                    <font face="Alvi Nastaleeq" size="3" color="#FFFFFF">
                        {{ session('app_locale', 'ENG') === 'URD' ? 'کہاں تک' : 'To' }}
                    </font>
                </td>
                <td style="border-top: 3px solid #8C76F0; border-left: 1px solid #000000;" align="center"
                    valign="middle" bgcolor="#7A68E0">
                    <font face="Alvi Nastaleeq" size="3" color="#FFFFFF">
                        {{ session('app_locale', 'ENG') === 'URD' ? 'کہاں سے' : 'From' }}
                    </font>
                </td>
                <td style="border-top: 3px solid #8C76F0; border-left: 1px solid #000000;" colspan="" align="center"
                    valign="middle" bgcolor="#7A68E0">
                    <font face="UL Sajid Heading" size="3" color="#FFFFFF">
                        {{ session('app_locale', 'ENG') === 'URD' ? 'تبدیل شدہ مقام' : 'Changed Place' }}
                    </font>
                </td>
                <td style="border-top: 3px solid #8C76F0; border-left: 1px solid #000000;" colspan="5" align="center"
                    valign="middle" bgcolor="#7A68E0">
                    <font face="UL Sajid Heading" size="3" color="#FFFFFF">
                        {{ session('app_locale', 'ENG') === 'URD' ? 'تبدیل شدہ کام' : 'Changed Work' }}
                    </font>
                </td>
                <td style="border-top: 3px solid #8C76F0; border-left: 1px solid #000000;" align="center"
                    valign="middle" bgcolor="#7A68E0">
                    <font face="Alvi Nastaleeq" size="3" color="#FFFFFF">
                        {{ session('app_locale', 'ENG') === 'URD' ? 'عمل کرنے کا وقت' : 'Time of Action' }}
                    </font>
                </td>
                <td style="border-top: 3px solid #8C76F0; border-left: 1px solid #000000;" align="center"
                    valign="middle" bgcolor="#7A68E0">
                    <font face="Alvi Nastaleeq" size="3" color="#FFFFFF">
                        {{ session('app_locale', 'ENG') === 'URD' ? 'عمل ہوا؟' : 'Action Done?' }}
                    </font>
                </td>
                <td style="border-top: 3px solid #8C76F0; border-left: 1px solid #000000;" colspan="4" align="center"
                    valign="middle" bgcolor="#7A68E0">
                    <font face="Alvi Nastaleeq" size="3" color="#FFFFFF">
                        {{ session('app_locale', 'ENG') === 'URD' ? 'مزید وضاحت' : 'More Details' }}
                    </font>
                </td>
                <td style="border-top: 3px solid #8C76F0; border-left: 1px solid #000000;" colspan="5" align="center"
                    valign="middle" bgcolor="#7A68E0">
                    <font face="UL Sajid Heading" size="3" color="#FFFFFF">
                        {{ session('app_locale', 'ENG') === 'URD' ? 'پیشگی جدول' : 'Advance Jadwal' }}
                    </font>
                </td>
                <td style="border-top: 3px solid #8C76F0; border-left: 1px solid #000000;" align="center"
                    valign="middle" bgcolor="#7A68E0">
                    <font face="Aslam" size="3" color="#FFFFFF">
                        {{ session('app_locale', 'ENG') === 'URD' ? 'کام کا وقت' : 'Work Time' }}
                    </font>
                </td>
                <td style="border-top: 3px solid #8C76F0; border-left: 1px solid #000000;" align="center"
                    valign="middle" bgcolor="#7A68E0">
                    <font face="Aslam" size="3" color="#FFFFFF">
                        {{ session('app_locale', 'ENG') === 'URD' ? 'مقام' : 'Place' }}
                    </font>
                </td>
                <td style="border-top: 3px solid #8C76F0; border-left: 1px solid #000000;" align="center"
                    valign="middle" bgcolor="#7A68E0">
                    <font face="Alvi Nastaleeq" size="3" color="#FFFFFF">
                        {{ session('app_locale', 'ENG') === 'URD' ? 'دن' : 'Day' }}
                    </font>
                </td>
                <td style="border-top: 3px solid #8C76F0; border-left: 1px solid #000000;" align="center"
                    valign="middle" bgcolor="#7A68E0">
                    <font face="Alvi Nastaleeq" size="3" color="#FFFFFF">
                        {{ session('app_locale', 'ENG') === 'URD' ? 'مدنی تاریخ' : 'Islamic Date' }}
                    </font>
                </td>
                <td style="border-top: 3px solid #8C76F0; border-left: 1px solid #000000; border-right: 3px solid #8C76F0"
                    align="center" valign="middle" bgcolor="#7A68E0">
                    <font face="Alvi Nastaleeq" size="3" color="#FFFFFF">
                        {{ session('app_locale', 'ENG') === 'URD' ? 'عیسوی تاریخ' : 'Gregorian Date' }}
                    </font>
                </td>
            </tr>

            @foreach ($dates as $dateInfo)
                @php
                    $entries = $groupedResults[$dateInfo['gregorian_date']] ?? [];
                    $rowspan = max(count($entries), 1);
                    $total = collect($entries)->sum('km_or_rent');
                @endphp

                {{-- ---------------- NO ENTRY CASE ---------------- --}}
                @if (!$entries)
                    <tr>
                        <td></td>
                        <td colspan="2" style="border-top:2px solid #8C76F0; border-left:3px solid #8C76F0;" bgcolor="#F8F8FF">
                        </td>
                        <td style="border-top:2px solid #8C76F0; border-left:1px solid #000;" bgcolor="#F8F8FF"></td>
                        <td style="border-top:2px solid #8C76F0; border-left:1px solid #000;" bgcolor="#F8F8FF"></td>
                        <td style="border-top:2px solid #8C76F0; border-left:1px solid #000;" bgcolor="#F8F8FF"></td>
                        <td style="border-top:2px solid #8C76F0; border-left:1px solid #000;" bgcolor="#F8F8FF"></td>
                        <td colspan="5" style="border-top:2px solid #8C76F0; border-left:1px solid #000;" bgcolor="#F8F8FF">
                        </td>
                        <td style="border-top:2px solid #8C76F0; border-left:1px solid #000;" bgcolor="#F8F8FF"></td>
                        <td style="border-top:2px solid #8C76F0; border-left:1px solid #000;" bgcolor="#F8F8FF"></td>
                        <td colspan="4" style="border-top:2px solid #8C76F0; border-left:1px solid #000;" bgcolor="#F8F8FF">
                        </td>
                        <td colspan="5" style="border-top:2px solid #8C76F0; border-left:1px solid #000;" bgcolor="#F8F8FF">
                        </td>
                        <td style="border-top:2px solid #8C76F0; border-left:1px solid #000;" bgcolor="#F8F8FF"></td>
                        <td style="border-top:2px solid #8C76F0; border-left:1px solid #000;" bgcolor="#F8F8FF"></td>

                        <td class="report-font" style="border-top:2px solid #8C76F0; border-left:1px solid #000;"
                            bgcolor="#F8F8FF">
                            {{ $dateInfo['day_name'] }}
                        </td>
                        <td class="report-font" style="border-top:2px solid #8C76F0; border-left:1px solid #000;"
                            bgcolor="#F8F8FF">
                            {{ $dateInfo['islamic_day'] }}
                        </td>
                        <td class="report-font"
                            style="border-top:2px solid #8C76F0; border-left:1px solid #000; border-right:3px solid #8C76F0;"
                            bgcolor="#F8F8FF">
                            {{ date('d', strtotime($dateInfo['gregorian_date'])) }}
                        </td>
                    </tr>
                @else

                    {{-- ---------------- ENTRY CASE ---------------- --}}
                    @foreach ($entries as $i => $e)
                        <tr>
                            <td></td>

                            {{-- TOTAL EXPENSE (rowspan) --}}
                            @if ($i == 0)
                                <td colspan="2" rowspan="{{ $rowspan }}"
                                    style="border-top:2px solid #8C76F0; border-left:3px solid #8C76F0;" bgcolor="#F8F8FF">
                                    {{ $total }}
                                </td>
                            @endif
                            <td class="report-font" style="border-top:2px solid #8C76F0; border-left:1px solid #000;"
                                bgcolor="#F8F8FF"></td>
                            <td class="report-font" style="border-top:2px solid #8C76F0; border-left:1px solid #000;"
                                bgcolor="#F8F8FF"></td>
                            <td class="report-font" style="border-top:2px solid #8C76F0; border-left:1px solid #000;"
                                bgcolor="#F8F8FF"></td>
                            <td class="report-font"
                                style="border-top:2px solid #8C76F0; border-left:1px solid #000;background-color: {{ $e->is_change == 1 ? '#F9E7B2' : '#F8F8FF' }}"
                                bgcolor="#F8F8FF">
                                {{ optional(json_decode($e->history))->place ?? '' }}
                            </td>
                            <td class="report-font" colspan="5"
                                style="border-top:2px solid #8C76F0; border-left:1px solid #000; background-color: {{ $e->is_change == 1 ? '#F9E7B2' : '#F8F8FF' }}">
                                {{ optional(json_decode($e->history))->work ?? '' }}
                            </td>
                            <td class="report-font" style="border-top:2px solid #8C76F0; border-left:1px solid #000;"
                                bgcolor="#F8F8FF">
                                {{ $e->is_practical == 1 ? $e->updated_at : '' }}
                            </td>
                            <td class="report-font" style="border-top:2px solid #8C76F0; border-left:1px solid #000;"
                                bgcolor="#F8F8FF">
                                {{ $e->is_practical == 1 ? ($e->reply_option == 1 ? ($e->reply_value == 1 ? (session('app_locale', 'ENG') === 'URD' ? 'جی ہاں' : 'Yes') : (session('app_locale', 'ENG') === 'URD' ? 'جی نہیں' : 'No')) : ($e->reply_option == 3 ? (json_decode($e->comparison_data, true)['get'] ?? '') : $e->reply_value)) : '' }}
                            </td>
                            <td class="report-font" colspan="4" style="border-top:2px solid #8C76F0; border-left:1px solid #000;"
                                bgcolor="#F8F8FF">
                                {{ $e->more_info ?? '' }}
                            </td>
                            <td class="report-font" colspan="5"
                                style="border-top:2px solid #8C76F0; border-left:1px solid #000; background-color: {{ ($e->role_id == 44 || $e->role_id == 45) ? '#FF5555' : (!is_null($e->madni_mashwara_id) ? '#73AF6F' : ($e->is_change == 1 ? '#F9E7B2' : '#F8F8FF')) }}">
                                {{ $e->work ?? '' }}
                            </td>
                            <td class="report-font" style="border-top:2px solid #8C76F0; border-left:1px solid #000;"
                                bgcolor="#F8F8FF">
                                {{ $e->start_time ? Carbon::parse($e->start_time)->format('h:i A') : '' }} <br>
                                {{ $e->end_time ? Carbon::parse($e->end_time)->format('h:i A') : '' }}
                            </td>
                            <td class="report-font" style="border-top:2px solid #8C76F0; border-left:1px solid #000;"
                                bgcolor="#F8F8FF">
                                {{ $e->place ?? '' }}
                            </td>

                            {{-- DATE ROWSPAN ONLY ON FIRST ROW --}}
                            @if ($i == 0)
                                <td class="report-font" rowspan="{{ $rowspan }}"
                                    style="border-top:2px solid #8C76F0; border-left:1px solid #000;" bgcolor="#F8F8FF">
                                    {{ $dateInfo['day_name'] }}
                                </td>
                                <td class="report-font" rowspan="{{ $rowspan }}"
                                    style="border-top:2px solid #8C76F0; border-left:1px solid #000;" bgcolor="#F8F8FF">
                                    {{ $dateInfo['islamic_day'] }}
                                </td>
                                <td class="report-font" rowspan="{{ $rowspan }}"
                                    style="border-top:2px solid #8C76F0; border-left:1px solid #000; border-right:3px solid #8C76F0;"
                                    bgcolor="#F8F8FF">
                                    {{ date('d', strtotime($dateInfo['gregorian_date'])) }}
                                </td>
                            @endif
                        </tr>
                    @endforeach
                @endif
            @endforeach

            <tr>
                <td height="59" align="left" valign="middle">
                    <font color="#000000"><br></font>
                </td>
                <td style="border-top: 3px solid #8C76F0; border-bottom: 2px solid #8C76F0; border-left: 3px solid #8C76F0; border-right: 3px solid #8C76F0"
                    colspan="27" align="center" valign="middle" bgcolor="#5A4AC0">
                    <font face="UL Sajid Heading" size="5" color="#FFFFFF">
                        {{ session('app_locale', 'ENG') === 'URD' ? 'میزان' : 'Summary' }}
                    </font>
                </td>
            </tr>
            <tr>
                <td height="58" align="center" valign="middle">
                    <font size="3" color="#000000"><br></font>
                </td>
                <td style="border-top: 2px solid #8C76F0; border-bottom: 2px solid #8C76F0; border-left: 2px solid #8C76F0; border-right: 2px solid #8C76F0"
                    colspan="3" align="center" valign="middle" bgcolor="#F0E8FF">
                    <font face="Alvi Nastaleeq" size="3" color="#000000">
                        {{ session('app_locale', 'ENG') === 'URD' ? 'فنانس ذمہ دار کے پاس ریکویسٹ پہنچنے کا وقت' : 'Time Request Reached Finance Responsible' }}
                    </font>
                </td>
                <td style="border-top: 2px solid #8C76F0; border-bottom: 2px solid #8C76F0; border-right: 2px solid #8C76F0"
                    colspan="3" align="center" valign="middle" bgcolor="#F0E8FF" sdval="2500" sdnum="1033;"><b>
                        <font face="Alvi Nastaleeq" size="3" color="#000000"></font>
                    </b></td>
                <td style="border-top: 2px solid #8C76F0; border-bottom: 2px solid #8C76F0; border-right: 2px solid #8C76F0"
                    colspan="3" align="center" valign="middle" bgcolor="#F0E8FF">
                    <font face="Alvi Nastaleeq" size="3" color="#000000">
                        {{ session('app_locale', 'ENG') === 'URD' ? 'کل ادائیگی' : 'Total Payment' }}
                    </font>
                </td>
                <td style="border-top: 2px solid #8C76F0; border-bottom: 2px solid #8C76F0; border-right: 2px solid #8C76F0"
                    colspan="3" align="center" valign="middle" bgcolor="#F0E8FF" sdval="5000" sdnum="1033;">
                    <font size="3" color="#000000"></font>
                </td>
                <td style="border-top: 2px solid #8C76F0; border-bottom: 2px solid #8C76F0; border-right: 2px solid #8C76F0"
                    colspan="2" align="center" valign="middle" bgcolor="#F0E8FF">
                    <font face="Alvi Nastaleeq" size="3" color="#000000">
                        {{ session('app_locale', 'ENG') === 'URD' ? 'کل اخراجات' : 'Total Expenses' }}
                    </font>
                </td>
                <td style="border-top: 2px solid #8C76F0; border-bottom: 2px solid #8C76F0; border-right: 2px solid #8C76F0"
                    colspan="3" align="center" valign="middle" bgcolor="#F0E8FF" sdnum="1033;1033;M/D/YYYY">
                    <font face="Calibari" size="3" color="#000000"></font>
                </td>
                <td style="border-top: 2px solid #8C76F0; border-bottom: 2px solid #8C76F0; border-right: 2px solid #8C76F0"
                    colspan="3" align="center" valign="middle" bgcolor="#F0E8FF">
                    <font face="Alvi Nastaleeq" size="3" color="#000000">
                        {{ session('app_locale', 'ENG') === 'URD' ? 'نگران کی طرف سے تصدیق کب ہوئی ؟' : 'When Was Supervisor Approval Done?' }}
                    </font>
                </td>
                <td style="border-top: 2px solid #8C76F0; border-bottom: 2px solid #8C76F0; border-right: 2px solid #8C76F0"
                    align="center" valign="middle" bgcolor="#F0E8FF">
                    <font face="Alvi Nastaleeq" size="3" color="#000000"></font>
                </td>
                <td style="border-top: 2px solid #8C76F0; border-bottom: 2px solid #8C76F0; border-right: 2px solid #8C76F0"
                    align="center" valign="middle" bgcolor="#F0E8FF">
                    <font face="Alvi Nastaleeq" size="3" color="#000000">
                        {{ session('app_locale', 'ENG') === 'URD' ? 'نگران کٹوتی' : 'Supervisor Deduction' }}
                    </font>
                </td>
                <td style="border-top: 2px solid #8C76F0; border-bottom: 2px solid #8C76F0; border-right: 2px solid #8C76F0"
                    align="center" valign="middle" bgcolor="#F0E8FF">
                    <font face="Alvi Nastaleeq" size="3" color="#000000"></font>
                </td>
                <td style="border-top: 2px solid #8C76F0; border-bottom: 2px solid #8C76F0; border-right: 2px solid #8C76F0"
                    colspan="1" align="center" valign="middle" bgcolor="#F0E8FF">
                    <font face="Alvi Nastaleeq" size="3" color="#000000">
                        {{ session('app_locale', 'ENG') === 'URD' ? 'نگران کی تصدیق' : 'Supervisor Approval' }}
                    </font>
                </td>
                <td style="border-top: 2px solid #8C76F0; border-bottom: 2px solid #8C76F0; border-right: 2px solid #8C76F0"
                    colspan="1" align="center" valign="middle" bgcolor="#F0E8FF">
                    <font face="Alvi Nastaleeq" size="3" color="#000000"></font>
                </td>
                <td style="border-top: 2px solid #8C76F0; border-bottom: 2px solid #8C76F0; border-right: 2px solid #8C76F0"
                    colspan="2" align="center" valign="middle" bgcolor="#F0E8FF">
                    <font face="Alvi Nastaleeq" size="3" color="#000000">
                        {{ session('app_locale', 'ENG') === 'URD' ? 'پیشگی جدول جمع کروانے کی تاریخ وقت' : 'Advance Jadwal Submission Date & Time' }}
                    </font>
                </td>
            </tr>
            <tr>
                <td height="57" align="center" valign="middle">
                    <font size="3" color="#000000"><br></font>
                </td>
                <td style="border-bottom: 2px solid #8C76F0; border-left: 2px solid #8C76F0; border-right: 2px solid #8C76F0"
                    colspan="3" align="center" valign="middle" bgcolor="#F0E8FF">
                    <font face="Calibari" size="3" color="#000000"></font>
                </td>
                <td style="border-bottom: 2px solid #8C76F0; border-right: 2px solid #8C76F0" colspan="3" align="center"
                    valign="middle" bgcolor="#F0E8FF">
                    <font face="Calibari" size="3" color="#000000"></font>
                </td>
                <td style="border-bottom: 2px solid #8C76F0; border-right: 2px solid #8C76F0" colspan="3" align="center"
                    valign="middle" bgcolor="#F0E8FF">
                    <font face="Alvi Nastaleeq" size="3" color="#000000">
                        {{ session('app_locale', 'ENG') === 'URD' ? 'ادائیگی کا وقت' : 'Payment Time' }}
                    </font>
                </td>
                <td style="border-bottom: 2px solid #8C76F0; border-right: 2px solid #8C76F0" colspan="3" align="center"
                    valign="middle" bgcolor="#F0E8FF" sdval="1500" sdnum="1033;">
                    <font size="3" color="#000000"></font>
                </td>
                <td style="border-bottom: 2px solid #8C76F0; border-right: 2px solid #8C76F0" colspan="2" align="center"
                    valign="middle" bgcolor="#F0E8FF">
                    <font face="Alvi Nastaleeq" size="3" color="#000000">
                        {{ session('app_locale', 'ENG') === 'URD' ? 'فنانس کٹوتی' : 'Finance Deduction' }}
                    </font>
                </td>
                <td style="border-bottom: 2px solid #8C76F0; border-right: 2px solid #8C76F0" colspan="3" align="center"
                    valign="middle" bgcolor="#F0E8FF">
                    <font face="Calibari" size="3" color="#000000"></font>
                </td>
                <td style="border-bottom: 2px solid #8C76F0; border-right: 2px solid #8C76F0" colspan="3" align="center"
                    valign="middle" bgcolor="#F0E8FF">
                    <font face="Alvi Nastaleeq" size="3" color="#000000">
                        {{ session('app_locale', 'ENG') === 'URD' ? 'جدول ذمہ دار کی طرف سے تصدیق کب ہوئی ؟' : 'When Was Jadwal Responsible Approval Done?' }}
                    </font>
                </td>
                <td style="border-bottom: 2px solid #8C76F0; border-right: 2px solid #8C76F0" align="center"
                    valign="middle" bgcolor="#F0E8FF">
                    <font size="3" color="#000000"> </font>
                </td>
                <td style="border-bottom: 2px solid #8C76F0; border-right: 2px solid #8C76F0" align="center"
                    valign="middle" bgcolor="#F0E8FF">
                    <font face="Alvi Nastaleeq" size="3" color="#000000">
                        {{ session('app_locale', 'ENG') === 'URD' ? 'جدول ذمہ دار کتؤتی' : 'Jadwal Responsible Deduction' }}
                    </font>
                </td>
                <td style="border-bottom: 2px solid #8C76F0; border-right: 2px solid #8C76F0" align="center"
                    valign="middle" bgcolor="#F0E8FF">
                    <font size="3" color="#000000"> </font>
                </td>
                <td style="border-bottom: 2px solid #8C76F0; border-right: 2px solid #8C76F0" colspan="1" align="center"
                    valign="middle" bgcolor="#F0E8FF">
                    <font face="Alvi Nastaleeq" size="3" color="#000000">
                        {{ session('app_locale', 'ENG') === 'URD' ? 'جدول ذمہ دارکی تصدق' : 'Jadwal Responsible Approval' }}
                    </font>
                </td>
                <td style=" border-bottom: 2px solid #8C76F0; border-right: 2px solid #8C76F0" colspan="1"
                    align="center" valign="middle" bgcolor="#F0E8FF">
                    <font face="Alvi Nastaleeq" size="3" color="#000000"></font>
                </td>
                <td style=" border-bottom: 2px solid #8C76F0; border-right: 2px solid #8C76F0" colspan="2"
                    align="center" valign="middle" bgcolor="#F0E8FF">
                    <font face="Alvi Nastaleeq" size="3" color="#000000">
                        {{ session('app_locale', 'ENG') === 'URD' ? 'عملی جدول جمع کروانے کی تاریخ وقت' : 'Practical Jadwal Submission Date & Time' }}
                    </font>
                </td>
            </tr>
        </table>
    </body>

</html>