@extends('layout.master')

@section('title', 'Practical Jadwal')
@section('heading', 'Practical Jadwal')

@section('css')
    <style>
        .calendar-button-row {
            display: flex;
            flex-wrap: wrap;
            gap: 10px;
            justify-content: space-between;
            align-items: center;
        }

        .calendar-button-row .btn {
            height: 40px;
            min-width: 120px;
            font-size: 14px;
            padding: 0 16px;
            border-radius: 22px;
            display: flex;
            justify-content: center;
            align-items: center;
            text-align: center;
            gap: 8px;
        }

        .calendar-button-row .btn svg {
            flex-shrink: 0;
        }

        /* Desktop and Tablet (min-width: 769px) */
        @media (min-width: 769px) {
            .calendar-button-row {
                flex-wrap: nowrap;
            }

            .calendar-button-row .col-md-4 {
                flex: 1;
                display: flex;
                justify-content: center;
            }

            .calendar-button-row .btn {
                width: 100%;
                max-width: 200px;
            }
        }

        /* Mobile (max-width: 768px) */
        @media (max-width: 768px) {
            .calendar-button-row {
                flex-direction: column;
                align-items: stretch;
            }

            .calendar-button-row .col-md-4 {
                width: 100%;
                margin-bottom: 10px;
            }

            .calendar-button-row .btn {
                width: 100%;
                max-width: 100%;
                font-size: 13px;
                padding: 0 12px;
            }
        }
        .tasks-table {
            margin-top: 20px;
        }

        .no-tasks {
            text-align: center;
            color: #888;
        }

        .hidden {
            display: none !important;
        }

        /* Desktop and tablet styles */
        @media (min-width: 769px) {

            .tasks-table th:nth-child(1),
            .tasks-table td:nth-child(1) {
                /* Work */
                width: 20%;
            }

            .tasks-table th:nth-child(2),
            .tasks-table td:nth-child(2) {
                /* Place */
                width: 17%;
            }

            .tasks-table th:nth-child(3),
            .tasks-table td:nth-child(3) {
                /* Department Name*/
                width: 12%;
            }

            .tasks-table th:nth-child(4),
            .tasks-table td:nth-child(4) {
                /* Start Time */
                width: 12%;
            }

            .tasks-table th:nth-child(5),
            .tasks-table td:nth-child(5) {
                /* End time */
                width: 12%;
            }

            .tasks-table th:nth-child(6),
            .tasks-table td:nth-child(6) {
                /* more info */
                width: 16%;
            }
            
            .tasks-table th:nth-child(7),
            .tasks-table td:nth-child(7) {
                /* Reply */
                width: 11%;
            }
            /* Modal aur button styling */
            .modal .form-control {
                margin-bottom: 10px;
            }


            /* Questions row styling */
            .questions-row {
                background-color: #f8f9fa;
            }

            .questions-list li {
                font-size: 14px;
                line-height: 1.5;
                color: #333;
                margin-bottom: 8px;
                display: flex;
                align-items: center;
                gap: 15px;
            }

            .questions-list li .question-text {
                width: 400px;
                display: inline-block;
            }

            .questions-list .form-check {
                margin: 0 10px;
            }

            .questions-list .form-check-label {
                font-size: 14px;
            }

            .questions-list .text-muted {
                font-style: italic;
                font-size: 14px;
            }

            .btn-link {
                color: #0d6efd;
                font-size: 14px;
            }

            /* Existing editable fields styling */
            .start-time,
            .end-time {
                width: 100%;
                padding: 4px;
                font-size: 14px;
            }

            .more-info {
                width: 100%;
                font-size: 14px;
                padding: 6px;
                resize: vertical;
            }
        }

        /* Mobile responsive styles */
        @media (max-width: 768px) {
            .tasks-table {
                border: 0;
            }

            .tasks-table table,
            .tasks-table thead,
            .tasks-table tbody,
            .tasks-table th,
            .tasks-table td,
            .tasks-table tr {
                display: block;
            }

            .tasks-table thead tr {
                position: absolute;
                top: -9999px;
                left: -9999px;
            }

            .tasks-table tr {
                background: #fff;
                border: 1px solid #ddd;
                border-radius: 8px;
                margin-bottom: 15px;
                padding: 15px;
                box-shadow: 0 2px 4px rgba(0, 0, 0, 0.1);
            }

            .tasks-table td {
                border: none;
                position: relative;
                padding: 8px 0 8px 35% !important;
                text-align: left;
                white-space: normal;
            }

            .tasks-table td:before {
                content: attr(data-label) ": ";
                position: absolute;
                left: 0;
                width: 30%;
                padding-right: 10px;
                white-space: nowrap;
                font-weight: bold;
                color: #333;
                font-size: 14px;
            }

            .tasks-table td:last-child {
                border-bottom: 0;
            }

            /* Form controls in mobile */
            .tasks-table .form-control {
                width: 100%;
                font-size: 14px;
                padding: 6px 10px;
            }

            .tasks-table textarea.form-control {
                min-height: 60px;
            }

            .tasks-table .form-check-inline {
                display: block;
                margin-bottom: 5px;
            }

            .tasks-table .form-check-input {
                margin-right: 8px;
            }






            /* Questions row styling for mobile */
            .questions-row {
                background-color: #f8f9fa;
                padding: 10px;
            }

            .questions-list li {
                font-size: 13px;
                line-height: 1.4;
                margin-bottom: 10px;
            }

            .questions-list .form-check {
                margin: 0 8px;
            }

            .questions-list .form-check-label {
                font-size: 13px;
            }

            .questions-list .text-muted {
                font-size: 12px;
            }

            .btn-link {
                font-size: 13px;
            }

            /* Existing editable fields styling for mobile */
            .start-time,
            .end-time {
                width: 100%;
                font-size: 13px;
                padding: 4px;
            }

            .more-info {
                width: 100%;
                font-size: 13px;
                padding: 6px;
                min-height: 50px;
            }
        }

        /* Loading state */
        .tasks-loading {
            text-align: center;
            padding: 40px;
            color: #666;
        }

        .error-message , .error-message-attendance{
            color: red;
            font-size: 12px;
            margin-top: 5px;
            display: none;
        }

        .error-message-more-info,
        .error-message-reply,
        .error-message-start-time,
        .error-message-end-time,
        .error-message-total,
        .error-message-get,
        [class*="error-message-question"] {
            color: red;
            font-size: 12px;
            margin-top: 5px;
            display: none;
        }

        #addmorework {
            font-size: 18px;
        }

        #addmorework:hover {
            text-decoration: underline;
        }

        .switch-container {
            margin-top: 10px;
        }

        .alternate-row {
            background-color: #f9f9f9;
            padding: 10px;
        }

        .alternate-row .row {
            margin: 0;
        }

        .alternate-row .select-work,
        .alternate-row .place-name,
        .alternate-row .start-time-new,
        .alternate-row .end-time-new,
        .alternate-row .more-info-new {
            width: 100%;
            padding: 6px;
            font-size: 14px;
            border: 1px solid #ced4da;
            border-radius: 4px;
        }

        .alternate-row .more-info-new {
            resize: vertical;
            min-height: 60px;
        }

        .alternate-row .error-message {
            font-size: 12px;
            color: #dc3545;
            margin-top: 4px;
        }

        @media (max-width: 768px) {
            .alternate-row {
                padding: 8px;
            }

            .alternate-row .select-work,
            .alternate-row .place-name,
            .alternate-row .start-time-new,
            .alternate-row .end-time-new,
            .alternate-row .more-info-new {
                font-size: 13px;
            }

            .alternate-row .more-info-new {
                min-height: 50px;
            }

            .alternate-row .col-md-4,
            .alternate-row .col-md-2 {
                margin-bottom: 8px;
            }
        }
    </style>
@endsection

@section('main-content')
    <main>
        <div class="container-fluid">
            <div class="row mb-3 breadcrumb-button-row align-items-center">
                <div class="col-12 col-md-auto">
                    @include('partials.breadcrumb')
                </div>
            </div>

            <div class="col-12">
                <div class="card">
                    <div class="card-body">
                        <div class="row calendar-button-row align-items-center mb-4 text-center text-md-start">
                            <!-- Selected Date -->
                            <div class="col-md-4 col-12 mb-3 mb-md-0 d-flex justify-content-md-start justify-content-center">
                                <div id="selected-date" class="btn btn-outline-primary b-r-22 fw-bolder px-4">
                                    {{ now()->format('Y-m-d') }}
                                </div>
                            </div>

                            <!-- New Work Add Button -->
                            <div class="col-md-4 col-12 mb-3 mb-md-0 d-flex justify-content-center">
                                <a href="#" data-bs-toggle="modal" data-bs-target="#addTaskModal"
                                    class="btn btn-outline-primary b-r-22 d-inline-flex align-items-center gap-2 px-4">
                                    + Add New
                                </a>
                            </div>

                            <!-- Submit Jadwal Button -->
                            <div class="col-md-4 col-12 d-flex justify-content-md-end justify-content-center">
                                <button
                                    class="btn btn-outline-primary submit-jadwal-btn b-r-22 d-inline-flex align-items-center gap-2 px-4"
                                    title="Submit the Practical Jadwal">
                                    <svg xmlns="http://www.w3.org/2000/svg" width="20" height="20"
                                        fill="currentColor" class="bi bi-send-check" viewBox="0 0 16 16">
                                        <path
                                            d="M15.964.686a.5.5 0 0 0-.65-.65L.767 5.855a.75.75 0 0 0-.124 1.329l4.995 3.178 1.531 2.406a.5.5 0 0 0 .844-.536L6.637 10.07l7.494-7.494-1.895 4.738a.5.5 0 1 0 .928.372l2.8-7Z" />
                                        <path
                                            d="M16 12.5a3.5 3.5 0 1 1-7 0 3.5 3.5 0 0 1 7 0Zm-1.993-1.679a.5.5 0 0 0-.705.708l.007.007 1.062 1.068-2.475 2.476a.5.5 0 0 0-.706-.708l-.008-.008-1.06-1.062a.5.5 0 1 0-.708.706l1.767 1.765a.5.5 0 0 0 .707 0l3.182-3.182a.5.5 0 0 0-.708-.708l-.008.007Z" />
                                    </svg>
                                    Submit
                                </button>
                            </div>
                        </div>
                        <div class="alert alert-primary alert-dismissible cookies-alert jadwal-submiited-alert d-none" role="alert">
                            <div class="d-flex justify-content-center">
                                <p class="mb-0 submitted-jadwal-msg">
                                </p>
                                <button aria-label="Close" class="btn-close" data-bs-dismiss="alert" type="button"></button>
                            </div>
                        </div>
                        <div class="tasks-table table-responsive" id="tasks-table" data-today="{{ now()->format('Y-m-d') }}"
                            data-previous-month-start="{{ now()->subMonth()->startOfMonth()->format('Y-m-d') }}"
                            data-get-tasks-url="{{ route('jadwal.get-tasks-by-date') }}"
                            data-update-tasks-url="{{ route('jadwal.update-practical-jadwal') }}"
                            data-submit-url="{{ route('jadwal.submit-practical-jadwal') }}"
                           data-event-attendance-url = "{{ route('event-attendance.practicalJadwal') }}"
                            data-csrf-token="{{ csrf_token() }}">
                            <table class="table table-bordered table-hover align-middle mb-0 mt-2"
                                style="background-color: #F3F3F3;">
                                <thead>
                                    <tr>
                                        <th>Work</th>
                                        <th>Place</th>
                                        <th>Department</th>
                                        <th>Start Time</th>
                                        <th>End Time</th>
                                        <th>More Info</th>
                                        <th>Reply</th>
                                    </tr>
                                </thead>
                                <tbody id="tasks-body">
                                    {{-- tasks list will appear here --}}
                                </tbody>
                            </table>
                        </div>
                        <!-- Add Task Modal -->
                        <div class="modal fade" id="addTaskModal" tabindex="-1" aria-labelledby="addTaskModalLabel"
                            aria-hidden="true">
                            <div class="modal-dialog modal-lg modal-dialog-centered">
                                <div class="modal-content">
                                    <div class="modal-header">
                                        <h5 class="modal-title" id="addTaskModalLabel">Add New Task</h5>
                                        <button aria-label="Close" class="btn-close m-0 fs-5" data-bs-dismiss="modal"
                                            type="button"></button>
                                    </div>
                                    <div class="modal-body">
                                        <form id="addTaskForm" method="POST" action="{{ route('jadwal.tasks.store') }}">
                                            @csrf
                                            <input type="hidden" name="date" id="selectedDateInput">

                                            <div class="mb-3">
                                                <label for="work" class="form-label">Work:</label>
                                                <select id="work" name="work" class="form-select" required>
                                                    <option value="">Select Work</option>
                                                    @foreach ($workTypes as $work)
                                                        <option value="{{ $work['heading'] }}"
                                                            data-task-id="{{ $work['id'] }}"
                                                            data-client-id="{{ $work['client_id'] }}"
                                                            data-country-id="{{ $work['pms_country_id'] }}"
                                                            data-dept-id="{{ $work['department_id'] }}"
                                                            data-meeting-type="{{ $work['meeting_type'] }}"
                                                            data-level-task="{{ $work['level_task'] }}"
                                                            data-level-id="{{ $work['level'] }}"
                                                            data-task-selected-hl-id="{{ $work['task_selected_hd_id'] ?? '' }}">
                                                            {{ $work['heading'] }}(Target:{{ $work['target'] }})
                                                        </option>
                                                    @endforeach
                                                </select>
                                                <input type="hidden" name="task_id" id="task_id">
                                                <input type="hidden" name="task_dept_id" id="task_dept_id">
                                                <div class="error-message" id="work-error">Please select a work</div>
                                            </div>
                                            <div class="mb-3">
                                                <label for="place" class="form-label">Place:</label>
                                                <input type="text" id="place" name="place" class="form-control">
                                                <div class="error-message" id="place-error">Please enter a place</div>
                                            </div>
                                            <div class="mb-3" id="hierarchy-container" style="display: none;">
                                                <label for="hierarchy" class="form-label">Hierarchy:</label>
                                                <select id="hd_id" name="hd_id" class="form-select"></select>
                                            </div>
                                            
                                            <div class="mb-3" id="department-container" style="display: none;">
                                                <label for="department" class="form-label">Department:</label>
                                                <input type="text" id="department" name="department" class="form-control" readonly>
                                            </div>
                                            <div class="mb-3">
                                                <label for="more_details" class="form-label">More Details:</label>
                                                <textarea id="more_details" name="more_info" class="form-control"></textarea>
                                            </div>
                                            <div class="d-flex justify-content-center">

                                                <button type="submit" class="btn btn-outline-primary" id="addwork">Add
                                                    Task</button>
                                            </div>

                                        </form>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <!-- Save button remains at the bottom -->
                        <div class="col-12 d-flex justify-content-center mt-3">
                            <button class="btn btn-outline-primary save-all-btn b-r-22" title="Save All Tasks">Save</button>
                        </div>
                    </div>
    </main>
    @php
    $lastOrgHierId = collect(session('user_role_levels.hierarchy_details'))->last()['org_hier_id'] ?? null;
    $role_selection = session('user_role_levels.user_type');
    @endphp
@endsection

@section('script')
    <script>
        window.workTypes = @json($workTypes);
        window.lastOrgHierId = @json($lastOrgHierId);
        window.role_selection = @json($role_selection);
    </script>
    <script src="{{ asset('js/practical-jadwal/practical-jadwal.js') }}"></script>
@endsection
