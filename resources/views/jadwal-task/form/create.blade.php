@extends('layout.master')

@section('title', 'Jadwal Entry Form')
@section('heading', 'Jadwal Entry Form')
@section('css')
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
                                    <option value="1" {{ old('work_type') == '1' ? 'selected' : '' }}>Madani Mashwara</option>
                                    <option value="2" {{ old('work_type') == '2' ? 'selected' : '' }}>Other Work</option>
                                </select>
                                <div class="invalid-feedback">Please select a valid type.</div>
                            </div>
                            <div class="col-md-4 conditional-field" id="meetingTypeField">
                                <label class="form-label">Type of Meeting</label>
                                <select class="form-select" id="validationCustom03" name="meeting_type">
                                    <option disabled selected value="">select the option</option>
                                    <option value="1" {{ old('meeting_type') == '1' ? 'selected' : '' }}>With One</option>
                                    <option value="2" {{ old('meeting_type') == '2' ? 'selected' : '' }}>With Everyone</option>
                                </select>
                                <div class="invalid-feedback">Please select a valid type.</div>
                            </div>
                            <div class="col-md-4 conditional-field" id="departMeetingField">
                                <label class="form-label">Meeting of Department</label>
                                <select class="form-select" id="validationCustom04" name="depart_meeting">
                                    <option disabled selected value="">select the option</option>
                                    <option value="1" {{ old('depart_meeting') == '1' ? 'selected' : '' }}>Yes</option>
                                    <option value="0" {{ old('depart_meeting') == '0' ? 'selected' : '' }}>No</option>
                                </select>
                                <div class="invalid-feedback">Please select a valid type.</div>
                            </div>
                            <div class="col-md-4">
                                <label class="form-label">Client</label>
                                <select class="form-select" id="validationCustom05" name="client" required>
                                    <option disabled selected value="">select the option</option>
                                    <option value="pakistan" {{ old('client') == 'pakistan' ? 'selected' : '' }}>Pakistan</option>
                                </select>
                                <div class="invalid-feedback">Please select a valid client.</div>
                            </div>
                            <div class="col-md-4">
                                <label class="form-label">Level</label>
                                <select class="form-select" id="validationCustom06" name="level" required>
                                    <option disabled selected value="">select the option</option>
                                    <option value="1" {{ old('level') == '1' ? 'selected' : '' }}>Country</option>
                                    <option value="2" {{ old('level') == '2' ? 'selected' : '' }}>Province</option>
                                </select>
                                <div class="invalid-feedback">Please select a valid level.</div>
                            </div>
                            <div class="col-md-4">
                                <label class="form-label">Time of Work</label>
                                <select class="form-select" id="validationCustom08" name="work_time" required>
                                    <option disabled selected value="">select the option</option>
                                    <option value="1" {{ old('work_time') == '1' ? 'selected' : '' }}>Daily</option>
                                    <option value="2" {{ old('work_time') == '2' ? 'selected' : '' }}>Weekly</option>
                                    <option value="3" {{ old('work_time') == '3' ? 'selected' : '' }}>Monthly</option>
                                </select>
                                <div class="invalid-feedback">Please select a valid time.</div>
                            </div>
                            <div class="col-md-4">
                                <label class="form-label">Reply Option</label>
                                <select class="form-select" id="replyOption" name="reply_option" required>
                                    <option disabled selected value="">select the option</option>
                                    <option value="1" {{ old('reply_option') == '1' ? 'selected' : '' }}>Check Box</option>
                                    <option value="2" {{ old('reply_option') == '2' ? 'selected' : '' }}>One Input Field</option>
                                    <option value="3" {{ old('reply_option') == '3' ? 'selected' : '' }}>Comparison Field</option>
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
                                    <option value="1" {{ old('travel_expenses') == '1' ? 'selected' : '' }}>Yes</option>
                                    <option value="0" {{ old('travel_expenses') == '0' ? 'selected' : '' }}>No</option>
                                </select>
                                <div class="invalid-feedback">Please select a valid travel expense.</div>
                            </div>
                            <div class="col-md-4">
                                <label class="form-label">Numbering Formula</label>
                                <select class="form-select" id="validationCustom11" name="numbering_formula" required>
                                    <option disabled selected value="">select the option</option>
                                    <option value="1" {{ old('numbering_formula') == '1' ? 'selected' : '' }}>In Percentage Terms</option>
                                    <option value="2" {{ old('numbering_formula') == '2' ? 'selected' : '' }}>In Terms of Numbers</option>
                                </select>
                                <div class="invalid-feedback">Please select a valid numbering formula.</div>
                            </div>
                            <div class="col-md-4">
                                <label class="form-label">Duration of Target Completion</label>
                                <select class="form-select" id="validationCustom12" name="duration" required>
                                    <option disabled selected value="">select the option</option>
                                    <option value="1" {{ old('duration') == '1' ? 'selected' : '' }}>One Month</option>
                                    <option value="2" {{ old('duration') == '2' ? 'selected' : '' }}>Two Month</option>
                                    <option value="3" {{ old('duration') == '3' ? 'selected' : '' }}>Three Month</option>
                                    <option value="4" {{ old('duration') == '4' ? 'selected' : '' }}>Four Month</option>
                                    <option value="5" {{ old('duration') == '5' ? 'selected' : '' }}>Five Month</option>
                                    <option value="6" {{ old('duration') == '6' ? 'selected' : '' }}>Six Month</option>
                                    <option value="7" {{ old('duration') == '7' ? 'selected' : '' }}>Seven Month</option>
                                    <option value="8" {{ old('duration') == '8' ? 'selected' : '' }}>Eight Month</option>
                                    <option value="9" {{ old('duration') == '9' ? 'selected' : '' }}>Nine Month</option>
                                    <option value="10" {{ old('duration') == '10' ? 'selected' : '' }}>Ten Month</option>
                                    <option value="11" {{ old('duration') == '11' ? 'selected' : '' }}>Eleven Month</option>
                                    <option value="12" {{ old('duration') == '12' ? 'selected' : '' }}>Twelve Month</option>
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
                                                    <option value="1" {{ $pointSetting['status'] == '1' ? 'selected' : '' }}>Excellent</option>
                                                    <option value="2" {{ $pointSetting['status'] == '2' ? 'selected' : '' }}>Better</option>
                                                    <option value="3" {{ $pointSetting['status'] == '3' ? 'selected' : '' }}>Satisfactory</option>
                                                    <option value="4" {{ $pointSetting['status'] == '4' ? 'selected' : '' }}>Weak</option>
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
                                                <option value="1" {{ old('point_settings.0.status') == '1' ? 'selected' : '' }}>Excellent</option>
                                                <option value="2" {{ old('point_settings.0.status') == '2' ? 'selected' : '' }}>Better</option>
                                                <option value="3" {{ old('point_settings.0.status') == '3' ? 'selected' : '' }}>Satisfactory</option>
                                                <option value="4" {{ old('point_settings.0.status') == '4' ? 'selected' : '' }}>Weak</option>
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
    <script src="{{ asset('js/jadwal-task/create.js') }}"></script>
@endsection