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
            top: 10px;
            right: 10px;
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
                                    <option value="1">Madani Mashwara</option>
                                    <option value="2">Other Work</option>
                                </select>
                                <div class="invalid-feedback">Please select a valid type.</div>
                            </div>
                            <div class="col-md-4 conditional-field" id="meetingTypeField">
                                <label class="form-label">Type of Meeting</label>
                                <select class="form-select" id="validationCustom03" name="meeting_type">
                                    <option disabled selected value="">select the option</option>
                                    <option value="1">With One</option>
                                    <option value="2">With Everyone</option>
                                </select>
                                <div class="invalid-feedback">Please select a valid type.</div>
                            </div>
                            <div class="col-md-4 conditional-field" id="departMeetingField">
                                <label class="form-label">Meeting of Department</label>
                                <select class="form-select" id="validationCustom04" name="depart_meeting">
                                    <option disabled selected value="">select the option</option>
                                    <option value="1">Yes</option>
                                    <option value="0">No</option>
                                </select>
                                <div class="invalid-feedback">Please select a valid type.</div>
                            </div>
                            <div class="col-md-4">
                                <label class="form-label">Client</label>
                                <select class="form-select" id="validationCustom05" name="client" required>
                                    <option disabled selected value="">select the option</option>
                                    <option value="pakistan">Pakistan</option>
                                </select>
                                <div class="invalid-feedback">Please select a valid client.</div>
                            </div>
                            <div class="col-md-4">
                                <label class="form-label">Level</label>
                                <select class="form-select" id="validationCustom06" name="level" required>
                                    <option disabled selected value="">select the option</option>
                                    <option value="1">Country</option>
                                    <option value="2">Province</option>
                                </select>
                                <div class="invalid-feedback">Please select a valid level.</div>
                            </div>
                            <div class="col-md-4">
                                <label class="form-label">Reply Option</label>
                                <select class="form-select" id="replyOption" name="reply_option" required>
                                    <option disabled selected value="">select the option</option>
                                    <option value="1">Check Box</option>
                                    <option value="2">One Input Field</option>
                                    <option value="3">Comparison Field</option>
                                </select>
                                <div class="invalid-feedback">Please select a valid reply option.</div>
                            </div>
                            <div class="col-md-4">
                                <label class="form-label">Time of Work</label>
                                <select class="form-select" id="validationCustom08" name="work_time" required>
                                    <option disabled selected value="">select the option</option>
                                    <option value="1">Daily</option>
                                    <option value="2">Weekly</option>
                                    <option value="3">Monthly</option>
                                </select>
                                <div class="invalid-feedback">Please select a valid time.</div>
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
                                    <option value="1">Yes</option>
                                    <option value="0">No</option>
                                </select>
                                <div class="invalid-feedback">Please select a valid travel expense.</div>
                            </div>
                            <div class="col-md-4">
                                <label class="form-label">Numbering Formula</label>
                                <select class="form-select" id="validationCustom11" name="numbering_formula" required>
                                    <option disabled selected value="">select the option</option>
                                    <option value="1">In Percentage Terms</option>
                                    <option value="2">In Terms of Numbers</option>
                                </select>
                                <div class="invalid-feedback">Please select a valid numbering formula.</div>
                            </div>
                            <div class="col-md-4">
                                <label class="form-label">Duration of Target Completion</label>
                                <select class="form-select" id="validationCustom12" name="duration" required>
                                    <option disabled selected value="">select the option</option>
                                    <option value="1">One Month</option>
                                    <option value="2">Two Month</option>
                                    <option value="2">Three Month</option>
                                    <option value="2">Four Month</option>
                                    <option value="2">Five Month</option>
                                    <option value="2">Six Month</option>
                                    <option value="2">Seven Month</option>
                                    <option value="2">Eight Month</option>
                                    <option value="2">Nine Month</option>
                                    <option value="2">Ten Month</option>
                                    <option value="2">Eleven Month</option>
                                    <option value="2">Twelve Months</option>
                                </select>
                                <div class="invalid-feedback">Please select a valid duration.</div>
                            </div>
                            <div class="app-divider-v dotted"></div>
                            <div class="d-flex justify-content-start">
                                <h4>Point Setting</h4>
                            </div>
                            <div id="pointSettingFields">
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
                                            <option value="1">Excellent</option>
                                            <option value="2">Better</option>
                                            <option value="3">Satisfactory</option>
                                            <option value="4">Weak</option>
                                        </select>
                                        <div class="invalid-feedback">Please select a valid status.</div>
                                        <div class="dynamic-field-actions">
                                            <!-- Default set ke liye delete icon nahi -->
                                        </div>
                                    </div>
                                </div>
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