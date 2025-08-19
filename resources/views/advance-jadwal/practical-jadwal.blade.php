@extends('layout.master')

@section('title', 'Practical Jadwal')
@section('heading', 'Practical Schedule')

@section('css')
<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/flatpickr/dist/flatpickr.min.css">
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

                    <div class="tasks-table table-responsive">
                        <table class="table table-bordered table-hover align-middle mb-0 mt-2" style="background-color: #F3F3F3; ">
                            <thead>
                                <tr>
                                    <th>Work</th>
                                    <th>Place</th>
                                    <th>Start Time</th>
                                    <th>End Time</th>
                                    <th>More Info</th>
                                    <th>reply</th>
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
</main>
@endsection

@section('script')
<script src="https://cdn.jsdelivr.net/npm/flatpickr"></script>
<script>
    $(document).ready(function () {

        let today = "{{ now()->format('Y-m-d') }}";
        let selectedDate = localStorage.getItem('selectedDate') || today;
        $("#selected-date").text(selectedDate);

        // Previous month ka pehla din (Laravel se)
        let previousMonthStart = "{{ now()->subMonth()->startOfMonth()->format('Y-m-d') }}";

        let datePicker = flatpickr("#selected-date", {
            dateFormat: "Y-m-d",
            defaultDate: selectedDate,
            minDate: previousMonthStart,  // restrict from previous month start
            maxDate: today,               // restrict till today
            onChange: function(dates, pickedDate, instance) {
                if (dates.length > 0) {
                    $("#selected-date").text(pickedDate);
                    localStorage.setItem('selectedDate', pickedDate);
                    loadTasks(pickedDate);
                }
            }
        });

        $("#selected-date").on("click", function() {
            datePicker.open();
        });

        function loadTasks(date) {
            $.ajax({
                url: '{{ route("jadwal.get-tasks-by-date") }}',
                method: 'POST',
                data: {
                    date: date,
                    _token: '{{ csrf_token() }}'
                },
                success: function(res) {
                    if (res.success && res.tasks.length > 0) {
                        let rows = '';
                        res.tasks.forEach(function(task) {
                            let replyContent = '';
                            if (task.reply_option == 1) {
                                replyContent = `
                                    <div class="form-check form-check-inline">
                                        <input class="form-check-input f-s-18" id="yes_${task.id}" name="reply_${task.id}" type="radio" value="yes" ${task.reply_value === 'yes' ? 'checked' : ''}>
                                        <label class="form-check-label" for="yes_${task.id}">Yes</label>
                                    </div>
                                    <div class="form-check form-check-inline">
                                        <input class="form-check-input f-s-18" id="no_${task.id}" name="reply_${task.id}" type="radio" value="no" ${task.reply_value === 'no' ? 'checked' : ''}>
                                        <label class="form-check-label" for="no_${task.id}">No</label>
                                    </div>`;
                            } else if (task.reply_option == 2){
                                replyContent = `<input type="text" class="form-control reply-input" value="${task.reply_value || ''}" placeholder="Enter reply">`;
                            } else if (task.reply_option == 3){
                                replyContent = 'Comparison field';
                            }
                            rows += `
                                <tr>
                                    <td data-label="Work">${task.work ?? ''}</td>
                                    <td data-label="Place">${task.place ?? ''}</td>
                                    <td data-label="Start Time"><input type="time" class="form-control start-time" value="${task.start_time ?? ''}"></td>
                                    <td data-label="End Time"><input type="time" class="form-control end-time" value="${task.end_time ?? ''}"></td>
                                    <td data-label="More Info"><textarea rows="2" class="form-control more-info" placeholder="More Info">${task.more_info ?? ''}</textarea></td>
                                    <td data-label="Reply">${replyContent}</td>
                                </tr>
                            `;
                        });
                        $('#tasks-body').html(rows);
                    } else {
                        $('#tasks-body').html('<tr><td colspan="6" class="no-tasks">No advance jadwal received on this date</td></tr>');
                    }
                },
                error: function() {
                    $('#tasks-body').html('<tr><td colspan="6" class="no-tasks">Error loading tasks</td></tr>');
                }
            });
        }

        // initial load
        loadTasks(selectedDate);
    });
</script>
@endsection
