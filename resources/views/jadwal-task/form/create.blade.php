@extends('layout.master')

@section('title', 'Jadwal Entry Form')
@section('heading', 'Jadwal Entry Form')
@section('css')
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
                        <form method="POST" action="{{ route('jad.form.store') }}" class="app-form rounded-control row g-3 needs-validation" novalidate>
                            @csrf
                            <div class="col-md-4">
                                <label class="form-label" for="validationCustom01">Heading of Work</label>
                                <input class="form-control" id="validationCustom01" name="heading" required type="text" value="{{ old('heading') }}" placeholder="Heading of Work">
                                <div class="invalid-feedback">Please select a valid heading.</div>
                            </div>
                            <div class="col-md-4">
                                <label class="form-label" for="validationCustom02">Type of Work</label>
                                <select class="form-select" id="validationCustom02" name="work_type" required>
                                    <option disabled selected value="">select the option</option>
                                    <option value="1">Madani Mashwara</option>
                                    <option value="2">Other Work</option>
                                </select>
                                <div class="invalid-feedback">Please select a valid type.</div>
                            </div>
                            <div class="col-md-4">
                                <label class="form-label" for="validationCustom03">Type of Meeting</label>
                                <select class="form-select" id="validationCustom03" name="meeting_type" required>
                                    <option disabled selected value="">select the option</option>
                                    <option value="1">with one</option>
                                    <option value="2">With everyone</option>
                                </select>
                                <div class="invalid-feedback">Please select a valid type.</div>
                            </div>
                            <div class="col-md-4">
                                <label class="form-label" for="validationCustom04">Meeting of Department</label>
                                <select class="form-select" id="validationCustom04" name="depart_meeting" required>
                                    <option disabled selected value="">select the option</option>
                                    <option value="1">yes</option>
                                    <option value="0">no</option>
                                </select>
                                <div class="invalid-feedback">Please select a valid type.</div>
                            </div>
                            <div class="col-md-4">
                                <label class="form-label" for="validationCustom03">Client</label>
                                <select class="form-select" id="validationCustom03" name="client" required>
                                    <option disabled selected value="">select the option</option>
                                    <option value="pakistan">Pakistan</option>
                                </select>
                                <div class="invalid-feedback">Please select a valid client.</div>
                            </div>
                            <div class="col-md-4">
                                <label class="form-label" for="validationCustom05">Level</label>
                                <select class="form-select" id="validationCustom05" name="level" required>
                                    <option disabled selected value="">select the option</option>
                                    <option value="1">country</option>
                                    <option value="2">province</option>
                                </select>
                                <div class="invalid-feedback">Please select a valid level.</div>
                            </div>
                            <div class="col-md-4">
                                <label class="form-label" for="validationCustom06">Reply Option</label>
                                <select class="form-select" id="validationCustom06" name="reply_option" required>
                                    <option disabled selected value="">select the option</option>
                                    <option value="1">Check Box</option>
                                    <option value="2">One Input Field</option>
                                    <option value="3">Comparison Field</option>
                                </select>
                                <div class="invalid-feedback">Please select a valid reply option.</div>
                            </div>
                            <div class="col-md-4">
                                <label class="form-label" for="validationCustom07">Time of Work</label>
                                <select class="form-select" id="validationCustom07" name="work_time" required>
                                    <option disabled selected value="">select the option</option>
                                    <option value="1">Daily</option>
                                    <option value="2">Weekly</option>
                                    <option value="3">Monthly</option>
                                </select>
                                <div class="invalid-feedback">Please select a valid time.</div>
                            </div>
                            <div class="col-md-4">
                                <label class="form-label" for="validationCustom08">Target</label>
                                <input class="form-control" id="validationCustom08" name="target" required type="text" value="{{ old('target') }}" placeholder="Target">
                                <div class="invalid-feedback">Please provide a valid target.</div>
                            </div>
                            <div class="col-md-4">
                                <label class="form-label" for="validationCustom09">Travel Expenses</label>
                                <select class="form-select" id="validationCustom09" name="travel_expenses" required>
                                    <option disabled selected value="">select the option</option>
                                    <option value="1">Yes</option>
                                    <option value="0">No</option>
                                </select>
                                <div class="invalid-feedback">Please select a valid travel expense.</div>
                            </div>
                            <div class="col-md-4">
                                <label class="form-label" for="validationCustom10">Numbering Formula</label>
                                <select class="form-select" id="validationCustom10" name="numbering_formula" required>
                                    <option disabled selected value="">select the option</option>
                                    <option value="1">In Percentage Terms</option>
                                    <option value="2">In Terms of Numbers</option>
                                </select>
                                <div class="invalid-feedback">Please select a valid numbering formula.</div>
                            </div>
                            <div class="col-md-4">
                                <label class="form-label" for="validationCustom11">Duration of Target Completion</label>
                                <select class="form-select" id="validationCustom11" name="duration" required>
                                    <option disabled selected value="">select the option</option>
                                    <option value="1">One Month</option>
                                    <option value="2">Two Month</option>
                                </select>
                                <div class="invalid-feedback">Please select a valid duration.</div>
                            </div>
                            <div class="app-divider-v dotted"></div>
                            <div class="d-flex justify-content-start">
                                <h4>Point Setting</h4>
                            </div>
                            <div class="col-md-3">
                                <input class="form-control" id="validationCustom12" name="start" required type="text" value="{{ old('start') }}" placeholder="Start">
                                <div class="invalid-feedback">Please provide a valid start.</div>
                            </div>
                            <div class="col-md-3">
                                <input class="form-control" id="validationCustom13" name="end" required type="text" value="{{ old('end') }}" placeholder="End">
                                <div class="invalid-feedback">Please provide a valid end.</div>
                            </div>
                            <div class="col-md-3">
                                <input class="form-control" id="validationCustom14" name="number_obtain" required type="text" value="{{ old('number_obtain') }}" placeholder="Number Obatined">
                                <div class="invalid-feedback">Please provide a valid number obtained.</div>
                            </div>
                            <div class="col-md-3">
                                <select class="form-select" id="validationCustom15" name="status" required>
                                    <option disabled selected value="">select the option</option>
                                    <option value="1">Excellent</option>
                                    <option value="2">Better</option>
                                    <option value="3">Satisfactory</option>
                                    <option value="4">Weak</option>
                                </select>
                                <div class="invalid-feedback">Please select a valid status.</div>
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
@endsection