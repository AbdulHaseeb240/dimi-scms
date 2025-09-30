@extends('layout.master')

@section('title', 'Event Attendance')
@section('heading', 'Event Attendance')
@section('css')
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/toastr.js/latest/toastr.min.css">
    <style>
        table.dataTable thead>tr>th.sorting_asc:before,
        table.dataTable thead>tr>th.sorting_desc:after,
        table.dataTable thead>tr>td.sorting_asc:before,
        table.dataTable thead>tr>td.sorting_desc:after {
            display: none !important;
            background-image: none !important;
            pointer-events: none !important;
        }

        table.dataTable thead>tr>th.sorting:after,
        table.dataTable thead>tr>th.sorting_asc:after,
        table.dataTable thead>tr>th.sorting_desc:after,
        table.dataTable thead>tr>th.sorting_asc_disabled:after,
        table.dataTable thead>tr>th.sorting_desc_disabled:after,
        table.dataTable thead>tr>td.sorting:after,
        table.dataTable thead>tr>td.sorting_asc:after,
        table.dataTable thead>tr>td.sorting_desc:after,
        table.dataTable thead>tr>td.sorting_asc_disabled:after,
        table.dataTable thead>tr>td.sorting_desc_disabled:after {
            display: none !important;
            background-image: none !important;
            pointer-events: none !important;
        }

        [dir="rtl"] .breadcrumb-button-row .text-md-end {
            text-align: end !important;
            /* Force left-align in RTL */
            justify-content: flex-start;
            /* Ensure flex content aligns left */
        }

        /* Search bar alignment */
        [dir="rtl"] .input-group {
            flex-direction: row-reverse;
        }

        /* Responsive adjustments */
        @media (max-width: 767.98px) {
            .breadcrumb-button-row .col-12:not(:last-child) {
                margin-bottom: 0.5rem;
            }

            .breadcrumb-button-row .text-md-end,
            #role-table_filter {
                text-align: end;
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
                <!-- Top Readonly Fields -->
                <div class="row mb-3">
                    <div class="col-md-3">
                        <label class="form-label" for="subject">Subject:</label>
                        <input type="text" class="form-control" name="subject" value="{{ $mashwara->subject }}" readonly>
                    </div>
                    <div class="col-md-3">
                        <label class="form-label" for="work_details">Work Details:</label>
                        <input type="text" class="form-control" name="work_details" value="{{ $mashwara->work_details }}"
                            readonly>
                    </div>
                    <div class="col-md-3">
                        <label class="form-label" for="location">Location:</label>
                        <input type="text" class="form-control" name="location" value="{{ $mashwara->location }}"
                            readonly>
                    </div>
                    <div class="col-md-3">
                        <label class="form-label" for="time_date">Date and Time:</label>
                        <input type="text" class="form-control" name="time_date" value="{{ $mashwara->time_date }}"
                            readonly>
                    </div>
                </div>
                <div class="row">
                    <div class="col-12">
                        <div class="card">
                            <div class="card-body p-0">
                                <div id="validationError" class="alert alert-danger alert-dismissible fade show d-none"
                                    role="alert">
                                    <span id="validationErrorMessage"></span>
                                    <button type="button" class="btn-close" data-bs-dismiss="alert"
                                        aria-label="Close"></button>
                                </div>
                            </div>
                            <div class="app-datatable-default overflow-auto">
                                <table id="attendanceTable"
                                    class="display app-data-table default-data-table dataTable no-footer">
                                    <thead>
                                        <tr>
                                            <th>Sr. No</th>
                                            <th>Name</th>
                                            <th>Responsibility</th>
                                            <th>Level</th>
                                            <th>QR Code</th>
                                            <th>Manual Attendance</th>
                                        </tr>
                                    </thead>
                                    <tbody></tbody>
                                </table>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
    </main>
@endsection
@section('script')
    <script>
        let ajaxUrl = "{{ route('event-attendance.show', $mashwara->id) }}";
        let csrfToken = "{{ csrf_token() }}";
        let mashwaraId = {{ $mashwara->id }};
    </script>
    <script src="{{ asset('js/event-attendance/list.js') }}"></script>
@endsection
