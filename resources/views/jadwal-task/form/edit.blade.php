@extends('layout.master')

@section('title', 'Task Entry Form')
@section('heading', 'Task Duplicate Entry Form')
@section('css')
    <style>
        .conditional-field {
            display: none !important;
        }
        .dynamic-field-set {
            border: 1px solid #ddd;
            padding: 10px;
            margin-bottom: 15px;
            position: relative;
        }
        .dynamic-field-actions {
            position: absolute;
            top: 5px;
            right: 7px;
        }
        .dynamic-field-actions i {
            cursor: pointer;
            margin-left: 10px;
            font-size: 1rem;
        }
        .select-basic-multiple-four {
            width: 100%;
        }
        .select2-selection__clear {
            font-size: 1rem;
            color: #6c757d; /* Bootstrap secondary */
            margin-right: 8px;
            cursor: pointer;
        }
        .select2-selection__clear:hover {
            color: #007bff; /* Bootstrap primary */
        }
        [dir="rtl"] .breadcrumb-button-row .text-md-end {
            text-align: end !important;
            /* Force left-align in RTL */
            justify-content: flex-start;
            /* Ensure flex content aligns left */
        }

        /* Responsive adjustments */
        @media (max-width: 767.98px) {
            .breadcrumb-button-row .col-12:not(:last-child) {
                margin-bottom: 0.5rem;
            }

            /* Ensure button alignment on mobile */
            .breadcrumb-button-row .text-md-end {
                text-align: end;
                /* Maintain alignment */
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
                <div class="col-12 col-md text-md-end">
                    <a href="{{ route('task.index') }}" class="btn btn-outline-primary b-r-22">List View</a>
                </div>
            </div>
            <div class="col-12">
                <div class="card">
                    <div class="card-body">
                        <form method="POST" action="{{ route('task.store') }}" class="app-form rounded-control row g-3 needs-validation" novalidate>
                            @csrf
                            <div class="col-md-4">
                                <label class="form-label">Heading of Work</label>
                                <input class="form-control" id="validationCustom01" name="heading" required type="text" value="" placeholder="Heading of Work">
                                <div class="invalid-feedback">Please select a valid heading.</div>
                            </div>
                            <div class="col-md-4">
                                <label class="form-label">Type of Work</label>
                                <select class="form-select" id="workType" name="work_type" required>
                                    <option disabled value="">select the option</option>
                                    @foreach (config('constants.WORK_TYPE_OPTIONS') as $value => $label)
                                        <option value="{{ $value }}" {{ $task->work_type == $value ? 'selected' : '' }}>{{ $label }}</option>
                                    @endforeach
                                </select>
                                <div class="invalid-feedback">Please select a valid type.</div>
                            </div>
                            <div class="col-md-4">
                                <label class="form-label">Level of Task</label>
                                <select class="form-select" id="level_task" name="level_task" required>
                                    <option disabled value="">select the option</option>
                                    @foreach (config('constants.LEVEL_OF_TASK_OPTIONS') as $value => $label)
                                        <option value="{{ $value }}" {{ $task->level_task == $value ? 'selected' : '' }}>{{ $label }}</option>
                                    @endforeach
                                </select>
                                <div class="invalid-feedback">Please select a valid Level.</div>
                            </div>
                            <div class="col-md-4 {{ $task->level_task == '2' ? 'conditional-field' : '' }}" id="meetingTypeField">
                                <label class="form-label">Type of Meeting</label>
                                <select class="form-select" id="validationCustom03" name="meeting_type">
                                    <option disabled value="">select the option</option>
                                    @foreach (config('constants.MEETING_TYPE_OPTIONS') as $value => $label)
                                        <option value="{{ $value }}" {{ $task->meeting_type == $value ? 'selected' : '' }}>{{ $label }}</option>
                                    @endforeach
                                </select>
                                <div class="invalid-feedback">Please select a valid type.</div>
                            </div>
                            <div class="col-md-4 {{ $task->level_task == '2' ? 'conditional-field' : '' }}" id="countryField">
                                <label class="form-label">Countries</label>
                                <select name="pms_country_id" id="pms_country_id" class="form-select">
                                    <option value="">Select Country</option>
                                    @if (isset($countries) && is_array($countries))
                                        @foreach ($countries as $country)
                                            <option value="{{ $country['id'] }}" {{ $task->pms_country_id == $country['id'] ? 'selected' : '' }}>{{ $country['name'] }}</option>
                                        @endforeach
                                    @endif
                                </select>
                                <div class="invalid-feedback">Please select a valid Countries.</div>
                            </div>
                            <div class="col-md-4 {{ $task->level_task == '2' ? 'conditional-field' : '' }}" id="clientField">
                                <label class="form-label">Client</label>
                                <select name="client_id" id="client_id" class="form-select">
                                    <option value="">Select Client</option>
                                    <!-- Clients will be loaded via AJAX -->
                                </select>
                                <div class="invalid-feedback">Please select a valid client.</div>
                            </div>
                            <div class="col-md-4 {{ $task->level_task == '2' || $task->meeting_type === '2' || $task->departments->count() > 1 ? 'conditional-field' : '' }}" id="departField">
                                <label class="form-label">Department</label>
                                <select name="department_id" id="department_id" class="form-select" {{ $task->meeting_type === '2' ? 'disabled' : '' }}>
                                    <option value="">Select Department</option>
                                    <!-- Departments will be loaded via AJAX -->
                                </select>
                                <div class="invalid-feedback">Please select a valid department.</div>
                            </div>
                            <div class="col-md-4 {{ $task->level_task == '2' || $task->meeting_type !== '2' && $task->departments->count() <= 1 ? 'conditional-field' : '' }}" id="multiDepartField">
                                <label class="form-label">Departments</label>
                                <select class="select-basic-multiple-four form-select" id="multi_department_id" multiple="multiple" name="department_id[]">
                                    <!-- Departments will be loaded via AJAX -->
                                </select>
                                <div class="invalid-feedback">Please select at least one department.</div>
                            </div>
                            <div class="col-md-4 {{ $task->level_task == '2' ? 'conditional-field' : '' }}" id="levelField">
                                <label class="form-label">Level</label>
                                <select name="level" id="level" class="form-select">
                                    <option value="">Select Level</option>
                                    <!-- Levels will be loaded via AJAX -->
                                </select>
                                <div class="invalid-feedback">Please select a valid level.</div>
                            </div>
                            <div class="col-md-4">
                                <label class="form-label">Time of Work</label>
                                <select class="form-select" id="validationCustom08" name="work_time" required>
                                    <option disabled value="">select the option</option>
                                    @foreach (config('constants.WORK_TIME_OPTIONS') as $value => $label)
                                        <option value="{{ $value }}" {{ $task->work_time == $value ? 'selected' : '' }}>{{ $label }}</option>
                                    @endforeach
                                </select>
                                <div class="invalid-feedback">Please select a valid time.</div>
                            </div>
                            <div class="col-md-4">
                                <label class="form-label">Reply Option</label>
                                <select class="form-select" id="replyOption" name="reply_option" required>
                                    <option disabled selected value="">select the option</option>
                                    @foreach (config('constants.REPLY_OPTION_OPTIONS') as $value => $label)
                                        <option value="{{ $value }}" {{ $task->reply_option == $value ? 'selected' : '' }}>{{ $label }}</option>
                                    @endforeach
                                </select>
                                <div class="invalid-feedback">Please select a valid reply option.</div>
                            </div>
                            <div class="col-md-4 conditional-target" id="targetField">
                                <label class="form-label">Target</label>
                                <input class="form-control" id="validationCustom09" name="target" type="number" value="{{ $task->target }}" placeholder="Target">
                                <div class="invalid-feedback">Please provide a valid target.</div>
                            </div>
                            <div class="col-md-4">
                                <label class="form-label">Travel Expenses</label>
                                <select class="form-select" id="validationCustom10" name="travel_expenses" required>
                                    <option disabled value="">select the option</option>
                                    @foreach (config('constants.TRAVEL_EXPENSES_OPTIONS') as $value => $label)
                                        <option value="{{ $value }}" {{ $task->travel_expenses == $value ? 'selected' : '' }}>{{ $label }}</option>
                                    @endforeach
                                </select>
                                <div class="invalid-feedback">Please select a valid travel expense.</div>
                            </div>
                            <div class="col-md-4">
                                <label class="form-label">Numbering Formula</label>
                                <select class="form-select" id="validationCustom11" name="numbering_formula" required>
                                    <option disabled value="">select the option</option>
                                    @foreach (config('constants.NUMBERING_FORMULA_OPTIONS') as $value => $label)
                                        <option value="{{ $value }}" {{ $task->numbering_formula == $value ? 'selected' : '' }}>{{ $label }}</option>
                                    @endforeach
                                </select>
                                <div class="invalid-feedback">Please select a valid numbering formula.</div>
                            </div>
                            <div class="col-md-4">
                                <label class="form-label">Duration of Target Completion</label>
                                <select class="form-select" id="validationCustom12" name="duration" required>
                                    <option disabled value="">select the option</option>
                                    @foreach (config('constants.DURATION_OPTIONS') as $value => $label)
                                        <option value="{{ $value }}" {{ $task->duration == $value ? 'selected' : '' }}>{{ $label }}</option>
                                    @endforeach
                                </select>
                                <div class="invalid-feedback">Please select a valid duration.</div>
                            </div>
                            <div class="app-divider-v dotted"></div>
                            <div class="d-flex justify-content-start">
                                <h4>Point Setting</h4>
                            </div>
                            <div id="pointSettingFields">
                                @forelse ($task->pointSettings as $index => $pointSetting)
                                    <div class="dynamic-field-set row g-3" data-index="{{ $index }}">
                                        <div class="col-md-3">
                                            <input class="form-control" id="start{{ $index }}" name="point_settings[{{ $index }}][start]" required type="number" value="{{ $pointSetting->start }}" placeholder="Start">
                                            <div class="invalid-feedback">Please provide a valid start.</div>
                                        </div>
                                        <div class="col-md-3">
                                            <input class="form-control" id="end{{ $index }}" name="point_settings[{{ $index }}][end]" required type="number" value="{{ $pointSetting->end }}" placeholder="End">
                                            <div class="invalid-feedback">Please provide a valid end.</div>
                                        </div>
                                        <div class="col-md-3">
                                            <input class="form-control" id="number_obtain{{ $index }}" name="point_settings[{{ $index }}][number_obtain]" required type="number" value="{{ $pointSetting->number_obtain }}" placeholder="Number Obtained">
                                            <div class="invalid-feedback">Please provide a valid number obtained.</div>
                                        </div>
                                        <div class="col-md-3">
                                            <select class="form-select" id="status{{ $index }}" name="point_settings[{{ $index }}][status]" required>
                                                <option disabled value="">select the option</option>
                                                @foreach (config('constants.POINT_SETTING_STATUS_OPTIONS') as $value => $label)
                                                    <option value="{{ $value }}" {{ $pointSetting->status == $value ? 'selected' : '' }}>{{ $label }}</option>
                                                @endforeach
                                            </select>
                                            <div class="invalid-feedback">Please select a valid status.</div>
                                            <div class="dynamic-field-actions">
                                                <i class="fa fa-trash text-danger remove-point-setting" style="cursor: pointer;"></i>
                                            </div>
                                        </div>
                                    </div>
                                @empty
                                    <div class="dynamic-field-set row g-3" data-index="0">
                                        <div class="col-md-3">
                                            <input class="form-control" id="start0" name="point_settings[0][start]" required type="number" placeholder="Start">
                                            <div class="invalid-feedback">Please provide a valid start.</div>
                                        </div>
                                        <div class="col-md-3">
                                            <input class="form-control" id="end0" name="point_settings[0][end]" required type="number" placeholder="End">
                                            <div class="invalid-feedback">Please provide a valid end.</div>
                                        </div>
                                        <div class="col-md-3">
                                            <input class="form-control" id="number_obtain0" name="point_settings[0][number_obtain]" required type="number" placeholder="Number Obtained">
                                            <div class="invalid-feedback">Please provide a valid number obtained.</div>
                                        </div>
                                        <div class="col-md-3">
                                            <select class="form-select" id="status0" name="point_settings[0][status]" required>
                                                <option disabled value="" selected>select the option</option>
                                                @foreach (config('constants.POINT_SETTING_STATUS_OPTIONS') as $value => $label)
                                                    <option value="{{ $value }}">{{ $label }}</option>
                                                @endforeach
                                            </select>
                                            <div class="invalid-feedback">Please select a valid status.</div>
                                            <div class="dynamic-field-actions">
                                            </div>
                                        </div>
                                    </div>
                                @endforelse
                            </div>
                            <div class="col-12">
                                <button type="button" class="btn btn-outline-primary add-point-setting"><i class="fa fa-plus"></i> Add Point</button>
                            </div>
                            <div class="app-divider-v dotted"></div>
                            <div class="col-md-4">
                                <div class="mt-4">
                                    <label class="form-label">Question List</label>
                                    <select class="select-basic-multiple-four form-select" multiple="multiple" name="selected_question[]">
                                        @foreach ($questions as $question)
                                            @if ($question->is_enable == 1)
                                                <option value="{{ $question->id }}" {{ in_array($question->id, $task->questions->pluck('id')->toArray()) ? 'selected' : '' }}>{{ $question->question }}</option>
                                            @endif
                                        @endforeach
                                    </select>
                                </div>
                            </div>
                            <div class="button-container">
                                <button class="btn btn-outline-primary b-r-22 me-3" type="submit">Save</button>
                            </div>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </main>
@endsection

@section('script')
    <script>
        window.AppRoutes = {
            clients: "{{ route('clients') }}",
            clientDepartments: "{{ route('client.departments') }}",
            hierarchyLevels: "{{ route('hier.levels') }}"
        };
        window.taskData = {
            pms_country_id: {{ $task->pms_country_id ?? 'null' }},
            client_id: {{ $task->client_id ?? 'null' }},
            department_id: {!! json_encode($task->departments->pluck('department_id')->toArray()) !!},
            level: {{ json_encode($task->level) }},
            meeting_type: {{ $task->meeting_type ?? 'null' }},
            pointSettingStatusOptions: {!! json_encode(config('constants.POINT_SETTING_STATUS_OPTIONS')) !!},
            reply_option: {{ json_encode($task->reply_option) }}
        };
    </script>
    <script src="{{ asset('js/jadwal-task/edit.js') }}"></script>
@endsection