@extends('layout.master')

@section('title', 'Practical Jadwal')
@section('heading', 'Practical Jadwal')

@section('css')
<style>
    .selected-date {
        padding: 10px;
        border: 1px solid #ccc;
        border-radius: 6px;
        cursor: pointer;
        background: #f7f7f7;
        text-align: center;
        margin-bottom: 20px;
    }
    .selected-date:hover {
        background: #e9e9e9;
    }
    .tasks-table {
        margin-top: 20px;
    }
    .no-tasks {
        text-align: center;
        color: #888;
    }

    /* Desktop and tablet styles */
    @media (min-width: 769px) {
        .tasks-table th:nth-child(1), .tasks-table td:nth-child(1) { /* Work */
            width: 25%;
        }
        .tasks-table th:nth-child(2), .tasks-table td:nth-child(2) { /* Place */
            width: 12%;
        }
        .tasks-table th:nth-child(3), .tasks-table td:nth-child(3) { /* Start Time */
            width: 12%;
        }
        .tasks-table th:nth-child(4), .tasks-table td:nth-child(4) { /* End Time */
            width: 12%;
        }
        .tasks-table th:nth-child(5), .tasks-table td:nth-child(5) { /* More Info */
            width: 20%;
        }
        .tasks-table th:nth-child(6), .tasks-table td:nth-child(6) { /* Reply */
            width: 19%;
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
            box-shadow: 0 2px 4px rgba(0,0,0,0.1);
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
    }

    /* Loading state */
    .tasks-loading {
        text-align: center;
        padding: 40px;
        color: #666;
    }

    /* Floating button */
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

        .error-message {
            color: red;
            font-size: 12px;
            margin-top: 5px;
            display: none;
        }
        .error-message-more-info, .error-message-reply {
            color: red;
            font-size: 12px;
            margin-top: 5px;
            display: none;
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
                    <div class="row">
                        <div class="col-md-2">
                            <div 
                                id="selected-date" 
                                class="selected-date" 
                                style="background:#8C76F0; color:#fff; font-weight:bold;">
                                {{ now()->format('Y-m-d') }}
                            </div>
                        </div>
                    </div>

                    <div class="tasks-table table-responsive" 
                        id="tasks-table"
                        data-today="{{ now()->format('Y-m-d') }}"
                        data-previous-month-start="{{ now()->subMonth()->startOfMonth()->format('Y-m-d') }}"
                        data-get-tasks-url="{{ route('jadwal.get-tasks-by-date') }}"
                        data-update-tasks-url="{{ route('jadwal.update-practical-jadwal') }}"
                        data-csrf-token="{{ csrf_token() }}">
                        <table class="table table-bordered table-hover align-middle mb-0 mt-2" style="background-color: #F3F3F3;">
                            <thead>
                                <tr>
                                    <th>Work</th>
                                    <th>Place</th>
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
                </div>
            </div>
        </div>
    </div>
    <button class="floating-save-btn save-all-btn" title="Save All Tasks">Save</button>
</main>
@endsection

@section('script')
<script src="{{ asset('js/practical-jadwal/practical-jadwal.js') }}"></script>
@endsection