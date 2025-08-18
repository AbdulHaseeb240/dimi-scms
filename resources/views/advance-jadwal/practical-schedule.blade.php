@extends('layout.master')

@section('title', 'Practical Schedule')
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
                                style="background:#8C76F0; color:#fff; font-weight:bold;"
                            >
                                {{ now()->format('Y-m-d') }}
                            </div>
                        </div>
                    </div>

                    <div class="tasks-table">
                        <table class="table table-bordered">
                            <thead>
                                <tr>
                                    <th>Work</th>
                                    <th>Place</th>
                                    <th>Start Time</th>
                                    <th>End Time</th>
                                    <th>More Info</th>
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

        // flatpickr setup
        let datePicker = flatpickr("#selected-date", {
            dateFormat: "Y-m-d",
            defaultDate: selectedDate,
            maxDate: "today",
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
                            rows += `
                                <tr>
                                    <td>${task.work ?? ''}</td>
                                    <td>${task.place ?? ''}</td>
                                    <td>${task.start_time ?? ''}</td>
                                    <td>${task.end_time ?? ''}</td>
                                    <td>${task.more_info ?? ''}</td>
                                </tr>
                            `;
                        });
                        $('#tasks-body').html(rows);
                    } else {
                        $('#tasks-body').html('<tr><td colspan="5" class="no-tasks">No advance table received on this date</td></tr>');
                    }
                },
                error: function() {
                    $('#tasks-body').html('<tr><td colspan="5" class="no-tasks">Error loading tasks</td></tr>');
                }
            });
        }

        // initial load
        loadTasks(selectedDate);
    });
</script>
@endsection
