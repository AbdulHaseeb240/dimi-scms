    @extends('layout.master')

    @section('title', 'Bulk Entry Form')
    @section('heading', 'Bulk Entry Form')

    @section('css')
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/flatpickr/dist/flatpickr.min.css">
    <link href="../assets/vendor/select/select2.min.css" rel="stylesheet" type="text/css">
    <style>
        .action-icon {
            cursor: pointer;
            background: #f8f9fa;
            border-left: none;
        }

        .action-icon:hover {
            background: #e9ecef;
        }

        .input-group-text i {
            font-size: 18px;
        }
    </style>

    @endsection

    @section('main-content')
    <main>
        <div class="container-fluid">

            <div class="row align-items-center mb-3 breadcrumb-button-row">
                <div class="col-12 col-md-auto">
                    @include('partials.breadcrumb')
                </div>
            </div>

            <div class="col-12">
                <div class="card">
                    <div class="card-body">
                        <form method="POST" action="{{ route('jadwal.bulk-store.advance.shura') }}" id="jadwalForm" class="row g-3">
                            @csrf
                            <div class="col-12 mt-3 p-3 border rounded field-container">
                                <div class="row g-3">
                                    <div class="col-md-4">
                                        <label>Work</label>
                                        <select class="select-basic-multiple-four form-select" name="work[]" id="work_drop" multiple required>
                                            @foreach ($workTypes as $workType)
                                            <option value="{{ $workType['heading'] }}"
                                                data-id="{{ $workType['id'] }}"
                                                data-country-id="{{ $workType['pms_country_id'] }}"
                                                data-client-id="{{ $workType['client_id'] }}"
                                                data-level-id="{{ $workType['level'] }}"
                                                data-dept-id="{{ $workType['department_id'] }}"
                                                data-meeting-type="{{ $workType['meeting_type'] }}"
                                                data-level-task="{{ $workType['level_task'] }}">
                                                {{ ucfirst($workType['heading']) }}
                                                (Target: {{ $workType['target'] }})
                                            </option>
                                            @endforeach
                                        </select>

                                        <!-- Hidden input for storing selected task_ids as comma-separated -->
                                        <div id="taskIdsContainer"></div>

                                    </div>

                                    <!-- Place -->
                                    <div class="col-md-4">
                                        <label>Place</label>
                                        <input class="form-control" name="place" type="text" placeholder="Enter the place">
                                    </div>

                                    <!-- Multiple Dates -->
                                    <div class="col-md-4">
                                        <label>Select Dates</label>
                                        <div class="input-group">
                                            <input type="text" class="form-control" id="multiDates" placeholder="Select Date">

                                            <!-- Hidden inputs will go here -->
                                            <div id="datesContainer"></div>

                                            <button class="btn btn-outline-secondary dropdown-toggle" data-bs-toggle="dropdown"></button>

                                            <ul class="dropdown-menu dropdown-menu-end">
                                                <li><a class="dropdown-item" id="selectMonthBtn">Select Full Month</a></li>
                                                <li><a class="dropdown-item text-danger" id="clearMonthBtn">Clear Month</a></li>
                                            </ul>
                                        </div>

                                    </div>

                                </div>


                                <!-- Extra Info -->
                                <div class="row g-3 mt-3">
                                    <div class="col-md-4">
                                        <label>Start Time</label>
                                        <input class="form-control" name="start_time" type="time">
                                    </div>
                                    <div class="col-md-4">
                                        <label>End Time</label>
                                        <input class="form-control" name="end_time" type="time">
                                    </div>
                                    <div class="col-md-4">
                                        <label>More Information</label>
                                        <input class="form-control" name="more_info" type="text" placeholder="Enter details">
                                    </div>
                                </div>

                            </div>

                            <div class="row g-3 mt-3">
                                <div class="col-md-12">
                                    <button type="submit" class="btn btn-primary btn-block">Save</button>
                                </div>
                            </div>

                        </form>

                    </div>
                </div>
            </div>
        </div>
    </main>

    @endsection

    @section('script')
    <script src="../assets/vendor/select/select2.min.js"></script>
    <script src="../assets/js/select.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/flatpickr"></script>
    <script>
        let fp = flatpickr("#multiDates", {
            mode: "multiple",
            dateFormat: "Y-m-d",
            onChange: function(selectedDates, dateStr, instance) {
                const container = document.getElementById("datesContainer");
                container.innerHTML = ""; // clear old hidden inputs

                selectedDates.forEach((d, i) => {
                    const formatted = instance.formatDate(d, "Y-m-d");
                    const input = document.createElement("input");
                    input.type = "hidden";
                    input.name = `dates[${i}]`; // array format
                    input.value = formatted;
                    container.appendChild(input);
                });
            }
        });

        document.getElementById("selectMonthBtn").addEventListener("click", function() {
            let today = new Date();
            let year = today.getFullYear();
            let month = today.getMonth();

            let dates = [];
            let lastDay = new Date(year, month + 1, 0).getDate();
            for (let i = 1; i <= lastDay; i++) {
                dates.push(new Date(year, month, i));
            }

            fp.setDate(dates, true); // trigger onChange → hidden inputs array will be created
        });

        document.getElementById("clearMonthBtn").addEventListener("click", function() {
            fp.clear();
            document.getElementById("datesContainer").innerHTML = ""; // remove all hidden inputs
        });
    </script>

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


    <script src="{{ asset('js/bulk-advance-jadwal-entry/bulk-create-advance.js') }}"></script>
    @endsection