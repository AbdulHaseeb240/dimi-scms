@extends('layout.master')

@section('title', 'Advance Jadwal Entry Form')
@section('heading', 'Advance Jadwal Entry Form')

@section('css')
    <style>
        .madani-mashwara{
            background-color: #d1e7dd !important;
        }
        [dir="rtl"] .breadcrumb-button-row .text-md-end {
            text-align: end !important;
            justify-content: flex-start;
        }

        /* Responsive adjustments */
        @media (max-width: 767.98px) {
            .breadcrumb-button-row .col-12:not(:last-child) {
                margin-bottom: 0.5rem;
            }

            .breadcrumb-button-row .text-md-end {
                text-align: end;
            }
        }

        /* Additional styling for new fields */
        .additional-fields {
            margin-top: 1rem;
        }

        /* Background for field containers */
        .field-container,
        .additional-fields-group {
            background-color: #f3f3f3;
            padding: 1rem;
            border-radius: 3rem;
        }

        /* Ensure field-container stays above additional fields */
        .field-container {
            position: relative;
            z-index: 10;
        }

        /* Ensure fields and button align properly */
        .field-row {
            display: flex;
            align-items: center;
        }

        /* Button styling */
        .toggle-btn {
            transition: background-color 0.3s ease, transform 0.3s ease;
        }

        .toggle-btn:hover {
            background-color: #5a6268;
            transform: scale(1.05);
        }

        /* Month dropdown styling */
        .month-select {
            margin-bottom: 1.5rem;
        }

        /* Date header styling */
        .date-header {
            font-size: 1.2rem;
            font-weight: bold;
            margin: 1rem 0 0.5rem;
            color: #333;
            position: relative;
            text-align: center;
            /* Center the button */
            height: 28px;
            /* Match button height */
            line-height: 28px;
            /* Vertical alignment */
        }

        .date-header span {
            position: absolute;
            left: 0;
            /* Date text on left */
            top: 50%;
            transform: translateY(-50%);
        }

        [dir="rtl"] .date-header span {
            left: auto;
            right: 0;
            /* Date text on right in RTL */
        }

        /* Plus button styling */
        .add-field-btn {
            background: none;
            border: none;
            padding: 0;
            cursor: pointer;
            outline: none;
            position: absolute;
            left: 50%;
            top: 50%;
            transform: translate(-50%, -50%);
            /* Exact center */
        }

        .plus-icon {
            width: 28px;
            height: 28px;
            position: relative;
            display: block;
            filter: drop-shadow(0 0 2px rgba(140, 118, 240, 0.3));
            /* Static soft shadow */
        }

        .plus-icon::before,
        .plus-icon::after {
            content: '';
            position: absolute;
            background: linear-gradient(45deg, #8C76F0, #A89EDB);
            /* Lighter gradient */
            border-radius: 2px;
        }

        .plus-icon::before {
            width: 28px;
            height: 6px;
            top: 50%;
            left: 50%;
            transform: translate(-50%, -50%);
        }

        .plus-icon::after {
            width: 6px;
            height: 28px;
            top: 50%;
            left: 50%;
            transform: translate(-50%, -50%);
        }

        [dir="rtl"] .add-field-btn {
            margin-left: 0;
            margin-right: 10px;
        }

        /* Floating Save Button */
        .floating-save-btn {
            position: fixed;
            height: 60px;
            width: 60px;
            bottom: 45px;
            left: 295px;
            z-index: 2000;
            box-shadow: 0 4px 8px rgba(0, 0, 0, 0.2);
            transition: transform 0.3s ease, background-color 0.3s ease, border-color 0.3s ease;
            display: flex;
            justify-content: center;
            align-items: center;
            border-radius: 50%;
            border: 2px solid #8C76F0;
            background-color: #8C76F0;
            color: #fff;
            font-weight: 500;
            font-size: 14px;
            text-align: center;
            line-height: 1;
        }

        .floating-save-btn:hover {
            background-color: #6f5bc0;
            border-color: #6f5bc0;
            color: #fff;
            transform: scale(1.1);
        }
        .field-container,
        .additional-fields-group {
            background-color: #f3f3f3;
            padding: 1rem;
            border-radius: 3rem;
        }
      
        .madani-mashwara-container {
            background-color: #e6f0fa;
            border-left: 4px solid #8C76F0;
            margin-top: 0.5rem;
        }
        /* RTL support for floating button */
        [dir="rtl"] .floating-save-btn {
            left: auto;
            right: 300px;
        }

        /* Responsive adjustments for floating button */
        @media (max-width: 767.98px) {
            .floating-save-btn {
                height: 50px;
                width: 50px;
                bottom: 45px;
                left: 22px;
                font-size: 12px;
                border-radius: 50%;
                background-color: #8C76F0;
                color: #fff;
            }

            [dir="rtl"] .floating-save-btn {
                left: auto;
                right: 10px;
            }
        }
    </style>
@endsection

@section('main-content')
    <main>
        <div class="container-fluid">
            <!-- Breadcrumb and Button Row -->
            <div class="row align-items-center mb-3 breadcrumb-button-row">
                <div class="col-12 col-md-auto">
                    @include('partials.breadcrumb')
                </div>
            </div>

            <div class="col-12">
                <div class="card">
                    <div class="card-body">
                        <!-- Display General Errors -->
                        @if ($errors->has('error'))
                            <div class="alert alert-danger error-message">
                                {{ $errors->first('error') }}
                            </div>
                        @endif

                        <!-- Month Dropdown -->
                        <div class="row month-select">
                            <div class="col-md-2 app-form rounded-control">
                               <select class="form-select" id="monthSelect" name="selected_month">
                                    @foreach (\App\Helpers\Helper::getMonthOptions(Auth::id()) as $month)
                                        <option value="{{ $month['value'] }}" 
                                            {{ request()->get('month') == $month['value'] ? 'selected' : ($month['selected'] ? 'selected' : '') }}>
                                            {{ $month['label'] }}
                                        </option>
                                    @endforeach
                                </select>
                            </div>
                        </div>

                        <!-- Single Form with Dynamic Fields -->
                        <form method="POST" action="{{ route('jadwal.store.advance') }}" id="jadwalForm"
                            class="app-form rounded-control row g-3">
                            @csrf
                            <!-- Hidden input to pass selected month -->
                            <input type="hidden" name="selected_month"
                                value="{{ request()->query('month', now()->format('Y-m')) }}">
                            <div id="formsContainer">
                                @foreach ($dates as $date)
                                    <div class="date-header">
                                        <span>{{ $date->format('d M y, D') }}</span>
                                        <button type="button" class="add-field-btn"><span class="plus-icon"></span></button>
                                    </div>
                                    @php
                                        $dateString = $date->format('Y-m-d');
                                        $entries = $savedEntries[$dateString] ?? [];
                                        $entryCount = count($entries);
                                        $madaniEntries = $madaniMashwaraEntries[$dateString] ?? [];
                                        $selectedEntries = $selectedHierarchyEntries[$dateString] ?? [];
                                        $userRoleLevels =  session('user_role_levels');
                                        $hierarchyDetails = isset($userRoleLevels['hierarchy_details']) ? (array) $userRoleLevels['hierarchy_details'] : [];
                                        $lastOrgHier = end($hierarchyDetails);
                                        $lastOrgHierId = $lastOrgHier['org_hier_id'] ?? null;
                                    @endphp
                                    
                                    @foreach ($entries as $index => $entry)
                                        <div class="col-12 field-container mt-2" data-index="{{ $index }}"
                                            data-date="{{ $dateString }}">
                                            @if (!empty($entry['id']))
                                                <input type="hidden" name="id[{{ $dateString }}][{{ $index }}]"
                                                    value="{{ $entry['id'] }}">
                                            @endif
                                            <div class="row g-3 field-row">
                                                <input type="hidden" name="task_selected_hd_id[{{ $dateString }}][{{ $index }}]" value="{{ $entry['task_selected_hd_id'] ?? '' }}">
                                                <input type="hidden" name="task_dept_id[{{ $dateString }}][{{ $index }}]" value="{{ $entry['task_dept_id'] ?? '' }}">
                                                <div class="col-md-3">
                                                    <select class="form-control" name="work[{{ $dateString }}][{{ $index }}]">
                                                        <option value="" disabled {{ empty($entry['work']) ? 'selected' : '' }}>
                                                            Select the work</option>
                                                        @foreach ($workTypes as $workType)
                                                            @php
                                                                $isUsedInMonth = !empty($usedWorkTypes) && in_array($workType['heading'], $usedWorkTypes);
                                                            @endphp
                                                            <option value="{{ $workType['heading'] }}" data-id="{{ $workType['id'] }}"
                                                            data-client-id="{{ $workType['client_id'] }}"
                                                            data-country-id="{{ $workType['pms_country_id'] }}"
                                                            data-dept-id="{{ $workType['department_id'] }}"
                                                            data-meeting-type ="{{ $workType['meeting_type'] }}"
                                                            data-level-task="{{ $workType['level_task'] }}"
                                                            data-level-id="{{ $workType['level'] }}"
                                                            data-task-selected-hl-id="{{ $workType['task_selected_hd_id'] ?? '' }}"
                                                                {{ isset($entry['work']) && $entry['work'] == $workType['heading'] ? 'selected' : '' }}>
                                                                {{ ucfirst($workType['heading']) }} (Target: {{ $workType['target'] }})
                                                            </option>
                                                            <style>
                                                                option[value="{{ $workType['heading'] }}"] {
                                                                    background-color:
                                                                        {{ $isUsedInMonth ? '#ffffff' : '#8C76F0' }}
                                                                    ;
                                                                }
                                                            </style>
                                                        @endforeach
                                                    </select>
                                                    <input type="hidden" name="task_id[{{ $dateString }}][{{ $index }}]"
                                                        value="{{ $entry['task_id'] ?? '' }}"> <!-- Add this -->
                                                </div>
                                                <div class="col-md-3">
                                                    <input class="form-control" name="place[{{ $dateString }}][{{ $index }}]"
                                                        type="text" placeholder="Enter the place"
                                                        value="{{ $entry['place'] ?? '' }}">
                                                </div>
                                                <div class="col-md-2">
                                                    <button type="button" class="btn btn-outline-secondary b-r-22 toggle-btn">More
                                                        Information</button>
                                                </div>
                                                @if (substr($dateString, 0, 7) !== now()->format('Y-m'))
                                                    <div class="col-md-2">
                                                        <button type="button" class="btn btn-danger delete-entry"
                                                            data-id="{{ $entry['id'] }}" data-date="{{ $dateString }}"
                                                            data-index="{{ $index }}">
                                                            <span class="text-white">&times;</span>
                                                        </button>
                                                    </div>
                                                @endif
                                            </div>
                                            <div class="additional-fields"
                                                style="{{ !empty($entry['start_time']) || !empty($entry['end_time']) || !empty($entry['more_info']) ? 'display: block;' : 'display: none;' }}">
                                                <div class="row g-3 additional-fields-group">
                                                    <div class="col-md-4">
                                                        <label class="form-label">Start Time</label>
                                                        <input class="form-control"
                                                            name="start_time[{{ $dateString }}][{{ $index }}]" type="time"
                                                            value="{{ $entry['start_time'] ?? '' }}">
                                                    </div>
                                                    <div class="col-md-4">
                                                        <label class="form-label">End Time</label>
                                                        <input class="form-control" name="end_time[{{ $dateString }}][{{ $index }}]"
                                                            type="time" value="{{ $entry['end_time'] ?? '' }}">
                                                    </div>
                                                    <div class="col-md-4">
                                                        <label class="form-label">More Information</label>
                                                        <input class="form-control"
                                                            name="more_info[{{ $dateString }}][{{ $index }}]" type="text"
                                                            placeholder="More Information" value="{{ $entry['more_info'] ?? '' }}">
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                    @endforeach
                                    @foreach ($madaniEntries as $index => $madaniEntry)
                                    <div class="col-12 field-container mt-2 madani-mashwara" 
                                        data-date="{{ $dateString }}" data-index="{{ $index }}">
                                        <div class="row g-3 field-row">
                                            <div class="col-md-4">
                                                <input class="form-control" type="text" 
                                                    value="{{ $madaniEntry['work'] }}" readonly>
                                                <input type="hidden" 
                                                    name="madni_mashwara_id[{{ $dateString }}][{{ $index }}]" 
                                                    value="{{ $madaniEntry['madni_mashwara_id'] }}">
                                                    @if (!empty($madaniEntry['id']))
                                                        <input type="hidden" name="madani_id[{{ $dateString }}][{{ $index }}]"
                                                            value="{{ $madaniEntry['id'] }}">
                                                    @endif
    
                                            </div>
                                            <div class="col-md-4">
                                                <input class="form-control" type="text" 
                                                    value="{{ $madaniEntry['place'] }}" 
                                                    name="madani_place[{{ $dateString }}][{{ $index }}]" readonly>
                                            </div>
                                            <div class="col-md-2">
                                                <button type="button" 
                                                        class="btn btn-outline-secondary b-r-22 toggle-btn">
                                                        More Information
                                                </button>
                                            </div>
                                            <div class="col-md-2">
                                                <span class="badge bg-secondary">
                                                        {{ $madaniEntry['role_selection'] }}
                                                </span>
                                            </div>
                                        </div>
                                        <div class="additional-fields" style="display: none;">
                                            <div class="row g-3 additional-fields-group">
                                                <div class="col-md-4">
                                                    <label class="form-label">Start Time</label>
                                                    <input class="form-control" 
                                                        name="madani_start_time[{{ $dateString }}][{{ $index }}]" 
                                                        type="time" 
                                                        value="{{ $madaniEntry['start_time'] }}" readonly>
                                                </div>
                                                <div class="col-md-4">
                                                    <label class="form-label">End Time</label>
                                                    <input class="form-control" 
                                                        name="madani_end_time[{{ $dateString }}][{{ $index }}]" 
                                                        type="time" 
                                                        value="{{ $madaniEntry['end_time'] ?? '' }}">
                                                </div>
                                                <div class="col-md-4">
                                                    <label class="form-label">More Information</label>
                                                    <input class="form-control" 
                                                        name="madani_more_info[{{ $dateString }}][{{ $index }}]" 
                                                        type="text" 
                                                        value="{{ $madaniEntry['more_info'] ?? '' }}" readonly>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                    @endforeach
                                    @foreach ($selectedEntries as $index => $selected)
                                    @php
                                    // Determine background class based on role_id
                                    $bgColor = in_array($selected['role_id'] ?? null, [44, 45]) 
                                        ? '#fab5ee' 
                                        : '#f3f4c6';
                                    $role_name = in_array($selected['role_id'] ?? null, [44, 45]) 
                                        ? $selected['role_name'] 
                                        : 'Nigran';    
                                     @endphp
                                    <div class="col-12 field-container mt-2 hierarchy-selected" 
                                    data-date="{{ $dateString }}" data-index="{{ $index }}" style="background-color: {{ $bgColor }};">
                                    <div class="row g-3 field-row">
                                        <div class="col-md-4">
                                            <input class="form-control" type="text" 
                                                value="{{ $selected['work'] }}" readonly>
                                            <input type="hidden" name="selected_ad_jd_id[{{ $dateString }}][{{ $index }}]" 
                                                value="{{ $selected['id'] }}">
                                            <input type="hidden" name="selected_task_id[{{ $dateString }}][{{ $index }}]" 
                                                value="{{ $selected['task_id'] }}">
                                            <input type="hidden" name="selected_work[{{ $dateString }}][{{ $index }}]" 
                                                value="{{ $selected['work'] }}">
                                            <input type="hidden" name="selected_task_selected_hd_id[{{ $dateString }}][{{ $index }}]" 
                                                value="{{ $selected['task_selected_hd_id']}}">      
                                                  
                                        </div>
                                        <div class="col-md-4">
                                            <input class="form-control" type="text" name="selected_place[{{ $dateString }}][{{ $index }}]" 
                                                value="{{ $selected['place'] }}" readonly>
                                        </div>
                                        <div class="col-md-2">
                                            <button type="button" class="btn btn-outline-secondary b-r-22 toggle-btn">
                                                More Information
                                            </button>
                                        </div>
                                        <div class="col-md-2">
                                            <span class="badge bg-secondary">{{ $role_name }}</span>
                                        </div>
                                    </div>
                            
                                    <div class="additional-fields"
                                    style="display:none">
                                        <div class="row g-3 additional-fields-group">
                                            <div class="col-md-3">
                                                <label class="form-label">Start Time</label>
                                                <input class="form-control" 
                                                    name="selected_start_time[{{ $dateString }}][{{ $index }}]" 
                                                    type="time" 
                                                    value="{{ $selected['start_time'] ?? '' }}" readonly>
                                            </div>
                                            <div class="col-md-3">
                                                <label class="form-label">End Time</label>
                                                <input class="form-control" 
                                                    name="selected_end_time[{{ $dateString }}][{{ $index }}]" 
                                                    type="time" 
                                                    value="{{ $selected['end_time'] ?? '' }}" readonly>
                                            </div>
                                            <div class="col-md-3">
                                                <label class="form-label">More Information</label>
                                                <input class="form-control" 
                                                    name="selected_more_info[{{ $dateString }}][{{ $index }}]" 
                                                    type="text" 
                                                    placeholder="More Information" 
                                                    value="{{ $selected['more_info'] ?? '' }}" readonly>
                                            </div>
                                        </div>
                                    </div>
                                    </div>
                                    @endforeach
                                    @if (empty($entries))
                                        <div class="col-12 field-container mt-2" data-index="0" data-date="{{ $dateString }}">
                                            <div class="row g-3 field-row">
                                                <div class="col-md-4">
                                                    <select class="form-control" name="work[{{ $dateString }}][0]">
                                                        <option value="" disabled selected>Select the work</option>
                                                        @foreach ($workTypes as $workType)
                                                            <option value="{{ $workType['heading'] }}" data-id="{{ $workType['id'] }}"
                                                            data-country-id ="{{ $workType['pms_country_id'] }}"
                                                                data-client-id ="{{ $workType['client_id'] }}"
                                                                data-level-id ="{{ $workType['level'] }}"
                                                                data-dept-id ="{{ $workType['department_id'] }}"
                                                                data-meeting-type ="{{ $workType['meeting_type'] }}"
                                                                data-level-task ="{{ $workType['level_task'] }}"
                                                                data-last-org-hierId = {{ $lastOrgHierId }}
                                                                >
                                                                {{ ucfirst($workType['heading']) }} (Target: {{ $workType['target'] }})
                                                            </option>
                                                        @endforeach
                                                    </select>
                                                    <input type="hidden" name="task_id[{{ $dateString }}][0]" value="">
                                                    <!-- Add this -->
                                                </div>
                                                <div class="col-md-4">
                                                    <input class="form-control" name="place[{{ $dateString }}][0]" type="text"
                                                        placeholder="Enter the place">
                                                </div>
                                                <div class="col-md-4">
                                                    <button type="button" class="btn btn-outline-secondary b-r-22 toggle-btn">More
                                                        Information</button>
                                                </div>
                                            </div>
                                            <div class="additional-fields" style="display: none;">
                                                <div class="row g-3 additional-fields-group">
                                                    <div class="col-md-4">
                                                        <label class="form-label">Start Time</label>
                                                        <input class="form-control" name="start_time[{{ $dateString }}][0]"
                                                            type="time">
                                                    </div>
                                                    <div class="col-md-4">
                                                        <label class="form-label">End Time</label>
                                                        <input class="form-control" name="end_time[{{ $dateString }}][0]"
                                                            type="time">
                                                    </div>
                                                    <div class="col-md-4">
                                                        <label class="form-label">More Information</label>
                                                        <input class="form-control" name="more_info[{{ $dateString }}][0]"
                                                            type="text" placeholder="More Information">
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                    @endif
                                @endforeach
                            </div>
                        </form>

                        <!-- Floating Save Button -->
                        <button type="submit" form="jadwalForm" class="floating-save-btn">Save</button>
                    </div>
                </div>
            </div>
        </div>
    </main>
@endsection

@section('script')
    <script>
        window.jadwalGetDatesUrl = '{{ route("advance.jadwal.getDates") }}';
        window.csrfToken = '{{ csrf_token() }}';
        window.workTypes = @json($workTypes);
    </script>
    @if (!empty($error))
        <script>
        Swal.fire({
            title: "",
            text: @json($error), 
            icon: "error",
            toast: false,       
            position: "center",   
            allowOutsideClick: false,
            confirmButtonColor: "#3085d6",
            cancelButtonColor: "#d33",
            confirmButtonText: "OK!"
        });
        </script>
    @endif


    <script src="{{ asset('js/advance-jadwal-entry/create-advance.js') }}"></script>
@endsection