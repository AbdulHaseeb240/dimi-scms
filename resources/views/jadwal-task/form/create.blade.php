@extends('layout.master')

@section('title', 'Jadwal Entry Form')
@section('heading', 'Jadwal Entry Form')
@section('css')
    <link href="{{asset('assets/vendor/select/select2.min.css')}}" rel="stylesheet" type="text/css">
    <style>
        .conditional-field {
            display: none;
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
        .highlight-field {
            animation: pulse-border 1.5s ease-in-out;
            border-radius: 0.375rem;
        }
        @keyframes pulse-border {
            0% {
                border: 2px solid #3498db;
                box-shadow: 0 0 5px rgba(52, 152, 219, 0.5);
            }
            50% {
                border: 2px solid #3498db;
                box-shadow: 0 0 15px rgba(52, 152, 219, 1);
            }
            100% {
                border: 2px solid #dee2e6; /* Match Bootstrap's default border */
                box-shadow: 0 0 5px rgba(52, 152, 219, 0.5);
            }
        }
    </style>
@endsection

@section('main-content')
    <main>
        <div class="container-fluid">
            <!-- Breadcrumb start -->
            @include('partials.breadcrumb')
            <!-- Breadcrumb end -->

            <div class="col-12">
                <div class="card">
                    <div class="card-header">
                        <div class="d-flex justify-content-end">
                            <a href="#" class="btn btn-primary btn-sm b-r-22">List View</a>
                        </div>
                    </div>
                    
                    <div class="card-body">
                        <form method="POST" action="{{ route('jadwal-form.store') }}" class="app-form rounded-control row g-3 needs-validation" novalidate>
                            @csrf
                            <div class="col-md-4">
                                <label class="form-label">Heading of Work</label>
                                <input class="form-control" id="validationCustom01" name="heading" required type="text" value="{{ old('heading') }}" placeholder="Heading of Work">
                                <div class="invalid-feedback">Please select a valid heading.</div>
                            </div>
                            <div class="col-md-4">
                                <label class="form-label">Type of Work</label>
                                <select class="form-select" id="workType" name="work_type" required>
                                    <option disabled selected value="">select the option</option>
                                    @foreach (config('constants.WORK_TYPE_OPTIONS') as $value => $label)
                                        <option value="{{ $value }}" {{ old('work_type') == $value ? 'selected' : '' }}>{{ $label }}</option>
                                    @endforeach
                                </select>
                                <div class="invalid-feedback">Please select a valid type.</div>
                            </div>
                            <div class="col-md-4">
                                <label class="form-label">Level of Task</label>
                                <select class="form-select" id="level_task" name="level_task" required>
                                    <option disabled selected value="">select the option</option>
                                    @foreach (config('constants.LEVEL_OF_TASK_OPTIONS') as $value => $label)
                                    <option value="{{ $value }}" {{ old('level_meeting') == $value ? 'selected' : '' }}>{{ $label }}</option>
                                    @endforeach
                                </select>
                                <div class="invalid-feedback">Please select a valid Level.</div>
                            </div>
                            <div class="col-md-4 conditional-field" id="meetingTypeField">
                                <label class="form-label">Type of Meeting</label>
                                <select class="form-select" id="validationCustom03" name="meeting_type">
                                    <option disabled selected value="">select the option</option>
                                    @foreach (config('constants.MEETING_TYPE_OPTIONS') as $value => $label)
                                        <option value="{{ $value }}" {{ old('meeting_type') == $value ? 'selected' : '' }}>{{ $label }}</option>
                                    @endforeach
                                </select>
                                <div class="invalid-feedback">Please select a valid type.</div>
                            </div>
                            <div class="col-md-4 conditional-field" id="countryField">
                                <label class="form-label">Countries</label>
                                <select class="form-select" id="validationCustom05" name="countries" required>
                                    <option disabled selected value="">select the option</option>
                                    @foreach (config('constants.COUNTRIES_OPTIONS') as $value => $label)
                                        <option value="{{ $value }}" {{ old('countries') == $value ? 'selected' : '' }}>{{ $label }}</option>
                                    @endforeach
                                </select>
                                <div class="invalid-feedback">Please select a valid Countries.</div>
                            </div>
                            <div class="col-md-4 conditional-field" id="clientField">
                                <label class="form-label">Client</label>
                                <select class="form-select" id="validationCustom06" name="client" required>
                                    <option disabled selected value="">select the option</option>
                                    @foreach (config('constants.CLIENT_OPTIONS') as $value => $label)
                                        <option value="{{ $value }}" {{ old('client') == $value ? 'selected' : '' }}>{{ $label }}</option>
                                    @endforeach
                                </select>
                                <div class="invalid-feedback">Please select a valid client.</div>
                            </div>
                            <div class="col-md-4 conditional-field" id="departField">
                                <label class="form-label">Department</label>
                                <select class="form-select" id="validationCustom13" name="department" required>
                                    <option disabled selected value="">select the option</option>
                                    @foreach (config('constants.DEPARTMENT_OPTIONS') as $value => $label)
                                        <option value="{{ $value }}" {{ old('department') == $value ? 'selected' : '' }}>{{ $label }}</option>
                                    @endforeach
                                </select>
                                <div class="invalid-feedback">Please select a valid department.</div>
                            </div>
                            <div class="col-md-4 conditional-field" id="levelField">
                                <label class="form-label">Level</label>
                                <select class="form-select" id="validationCustom14" name="level" required>
                                    <option disabled selected value="">select the option</option>
                                    @foreach (config('constants.LEVEL_OPTIONS') as $value => $label)
                                        <option value="{{ $value }}" {{ old('level') == $value ? 'selected' : '' }}>{{ $label }}</option>
                                    @endforeach
                                </select>
                                <div class="invalid-feedback">Please select a valid level.</div>
                            </div>
                            <div class="col-md-4">
                                <label class="form-label">Time of Work</label>
                                <select class="form-select" id="validationCustom08" name="work_time" required>
                                    <option disabled selected value="">select the option</option>
                                    @foreach (config('constants.WORK_TIME_OPTIONS') as $value => $label)
                                        <option value="{{ $value }}" {{ old('work_time') == $value ? 'selected' : '' }}>{{ $label }}</option>
                                    @endforeach
                                </select>
                                <div class="invalid-feedback">Please select a valid time.</div>
                            </div>
                            <div class="col-md-4">
                                <label class="form-label">Reply Option</label>
                                <select class="form-select" id="replyOption" name="reply_option" required>
                                    <option disabled selected value="">select the option</option>
                                    @foreach (config('constants.REPLY_OPTION_OPTIONS') as $value => $label)
                                        <option value="{{ $value }}" {{ old('reply_option') == $value ? 'selected' : '' }}>{{ $label }}</option>
                                    @endforeach
                                </select>
                                <div class="invalid-feedback">Please select a valid reply option.</div>
                            </div>
                            <div class="col-md-4 conditional-target" id="targetField">
                                <label class="form-label">Target</label>
                                <input class="form-control" id="validationCustom09" name="target" required type="text" value="{{ old('target') }}" placeholder="Target">
                                <div class="invalid-feedback">Please provide a valid target.</div>
                            </div>
                            <div class="col-md-4">
                                <label class="form-label">Travel Expenses</label>
                                <select class="form-select" id="validationCustom10" name="travel_expenses" required>
                                    <option disabled selected value="">select the option</option>
                                    @foreach (config('constants.TRAVEL_EXPENSES_OPTIONS') as $value => $label)
                                        <option value="{{ $value }}" {{ old('travel_expenses') == $value ? 'selected' : '' }}>{{ $label }}</option>
                                    @endforeach
                                </select>
                                <div class="invalid-feedback">Please select a valid travel expense.</div>
                            </div>
                            <div class="col-md-4">
                                <label class="form-label">Numbering Formula</label>
                                <select class="form-select" id="validationCustom11" name="numbering_formula" required>
                                    <option disabled selected value="">select the option</option>
                                    @foreach (config('constants.NUMBERING_FORMULA_OPTIONS') as $value => $label)
                                        <option value="{{ $value }}" {{ old('numbering_formula') == $value ? 'selected' : '' }}>{{ $label }}</option>
                                    @endforeach
                                </select>
                                <div class="invalid-feedback">Please select a valid numbering formula.</div>
                            </div>
                            <div class="col-md-4">
                                <label class="form-label">Duration of Target Completion</label>
                                <select class="form-select" id="validationCustom12" name="duration" required>
                                    <option disabled selected value="">select the option</option>
                                    @foreach (config('constants.DURATION_OPTIONS') as $value => $label)
                                        <option value="{{ $value }}" {{ old('duration') == $value ? 'selected' : '' }}>{{ $label }}</option>
                                    @endforeach
                                </select>
                                <div class="invalid-feedback">Please select a valid duration.</div>
                            </div>
                            <div class="app-divider-v dotted"></div>
                            <div class="d-flex justify-content-start">
                                <h4>Point Setting</h4>
                            </div>
                            <div id="pointSettingFields">
                                @if (old('point_settings'))
                                    @foreach (old('point_settings') as $index => $pointSetting)
                                        <div class="dynamic-field-set row g-3" data-index="{{ $index }}">
                                            <div class="col-md-3">
                                                <input class="form-control" id="start{{ $index }}" name="point_settings[{{ $index }}][start]" required type="text" value="{{ $pointSetting['start'] }}" placeholder="Start">
                                                <div class="invalid-feedback">Please provide a valid start.</div>
                                            </div>
                                            <div class="col-md-3">
                                                <input class="form-control" id="end{{ $index }}" name="point_settings[{{ $index }}][end]" required type="text" value="{{ $pointSetting['end'] }}" placeholder="End">
                                                <div class="invalid-feedback">Please provide a valid end.</div>
                                            </div>
                                            <div class="col-md-3">
                                                <input class="form-control" id="number_obtain{{ $index }}" name="point_settings[{{ $index }}][number_obtain]" required type="text" value="{{ $pointSetting['number_obtain'] }}" placeholder="Number Obtained">
                                                <div class="invalid-feedback">Please provide a valid number obtained.</div>
                                            </div>
                                            <div class="col-md-3">
                                                <select class="form-select" id="status{{ $index }}" name="point_settings[{{ $index }}][status]" required>
                                                    <option disabled selected value="">select the option</option>
                                                    @foreach (config('constants.POINT_SETTING_STATUS_OPTIONS') as $value => $label)
                                                        <option value="{{ $value }}" {{ $pointSetting['status'] == $value ? 'selected' : '' }}>{{ $label }}</option>
                                                    @endforeach
                                                </select>
                                                <div class="invalid-feedback">Please select a valid status.</div>
                                                <div class="dynamic-field-actions">
                                                    <i class="fa fa-trash remove-point-setting"></i>
                                                </div>
                                            </div>
                                        </div>
                                    @endforeach
                                @else
                                    <div class="dynamic-field-set row g-3" data-index="0">
                                        <div class="col-md-3">
                                            <input class="form-control" id="start0" name="point_settings[0][start]" required type="text" value="{{ old('point_settings.0.start') }}" placeholder="Start">
                                            <div class="invalid-feedback">Please provide a valid start.</div>
                                        </div>
                                        <div class="col-md-3">
                                            <input class="form-control" id="end0" name="point_settings[0][end]" required type="text" value="{{ old('point_settings.0.end') }}" placeholder="End">
                                            <div class="invalid-feedback">Please provide a valid end.</div>
                                        </div>
                                        <div class="col-md-3">
                                            <input class="form-control" id="number_obtain0" name="point_settings[0][number_obtain]" required type="text" value="{{ old('point_settings.0.number_obtain') }}" placeholder="Number Obtained">
                                            <div class="invalid-feedback">Please provide a valid number obtained.</div>
                                        </div>
                                        <div class="col-md-3">
                                            <select class="form-select" id="status0" name="point_settings[0][status]" required>
                                                <option disabled selected value="">select the option</option>
                                                @foreach (config('constants.POINT_SETTING_STATUS_OPTIONS') as $value => $label)
                                                    <option value="{{ $value }}" {{ old('point_settings.0.status') == $value ? 'selected' : '' }}>{{ $label }}</option>
                                                @endforeach
                                            </select>
                                            <div class="invalid-feedback">Please select a valid status.</div>
                                            <div class="dynamic-field-actions">
                                                <!-- Default set ke liye delete icon nahi -->
                                            </div>
                                        </div>
                                    </div>
                                @endif
                            </div>
                            <div class="col-12">
                                <button type="button" class="btn btn-success btn-sm add-point-setting"><i class="fa fa-plus"></i> Add Point</button>
                            </div>
                            <div class="app-divider-v dotted"></div>
                            <div class="col-md-4">
                                <div class="select_dark mt-4">
                                    <label class="form-label">Question List</label>
                                    <select class="select-basic-multiple-four w-100" multiple="multiple"
                                            name="selected_question[]">
                                            @foreach ($jadwal_question_list as $question)
                                            <option value="{{ $question->id }}" {{ old('selected_question') == $question->id ? 'selected' : '' }}>{{ $question->question }}</option>
                                        @endforeach
                                    </select>
                                </div>
                            </div>
                            <div class="col-12 d-flex justify-content-center">
                                <button class="btn btn-primary b-r-22" type="submit">Submit form</button>
                            </div>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </main>
@endsection

@section('script')
    <script src="{{ asset('assets/js/formvalidation.js') }}"></script>
    <!-- select2 -->
    <script src="{{asset('assets/vendor/select/select2.min.js')}}"></script>
    <script src="{{asset('assets/js/select.js')}}"></script>
    <script src="{{ asset('js/jadwal-task/create.js') }}"></script>
    
@endsection
