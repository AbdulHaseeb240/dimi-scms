@extends('layout.master')

@section('title', 'Madani Mashwara Edit')
@section('heading', 'Madani Mashwara Edit')
@section('css')
    <style>
        /* Responsive adjustments for breadcrumb and button */
        @media (max-width: 767.98px) {
            .breadcrumb-button-row .col-12:not(:last-child) {
                margin-bottom: 0.5rem;
            }
        }
    </style>
@endsection
@section('main-content')
    <main>
        <div class="container-fluid">
            <div id="validationError" class="alert alert-danger alert-dismissible fade show d-none mt-2" role="alert">
                <span id="validationErrorMessage"></span>
                <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
            </div>
            <!-- Breadcrumb and Button Row -->
            <div class="row align-items-center mb-3 breadcrumb-button-row">
                <div class="col-12 col-md-auto">
                    @include('partials.breadcrumb')
                </div>
                <div class="col-12 col-md text-md-end">
                    <a href="{{ route('madani-mashwara.index') }}" class="btn btn-outline-primary b-r-22">List View</a>
                    @if ($errors->any())
                        <div class="alert alert-danger dark alert-dismissible fade show" role="alert" id="flashmessage">
                            <ul class="mb-0">
                                @foreach ($errors->all() as $error)
                                    <li>{{ $error }}</li>
                                @endforeach
                            </ul>
                            <button class="btn-close" type="button" data-bs-dismiss="alert" aria-label="Close"></button>
                        </div>
                    @endif
                </div>
            </div>
            <div class="col-12">
                <div class="card">
                    <div class="card-body">
                        <form class="app-form rounded-control row g-3" id="searchForm" method="POST"
                            action="{{ route('madani-mashwara.update',$madanimashwara->id) }}">
                            @csrf
                               @method('PUT') 
                            <div class="row g-3 first-row">
                                <div class="row g-3 first-row">
                                    <div class="col-md-3">
                                        <label class="form-label" for="subject">Subject:</label>
                                        <input type="text" name="subject" id="subject" class="form-control"
                                            value="{{ old('subject', $madanimashwara->subject) }}">
                                        <span class="text-danger error-message" id="subject_error"></span>
                                        @error('subject')
                                            <span class="text-danger">{{ $message }}</span>
                                        @enderror
                                    </div>
                                    <div class="col-md-3">
                                        <label class="form-label" for="work_details">Work Details:</label>
                                        <input type="text" name="work_details" id="work_details" class="form-control"
                                            value= "{{ old('work_details', $madanimashwara->work_details) }}">
                                        <span class="text-danger error-message" id="work_details_error"></span>
                                        @error('work_details')
                                            <span class="text-danger">{{ $message }}</span>
                                        @enderror
                                    </div>
                                    <div class="col-md-3">
                                        <label class="form-label" for="location">Location:</label>
                                        <input type="text" name="location" id="location" class="form-control"
                                            value="{{ old('location', $madanimashwara->location) }}">
                                        <span class="text-danger error-message" id="location_error"></span>
                                        @error('location')
                                            <span class="text-danger">{{ $message }}</span>
                                        @enderror
                                    </div>
                                    <div class="col-md-3">
                                        <label class="form-label" for="time_date">Date and Time:</label>

                                        <input type="datetime-local" name="time_date" id="time_date" class="form-control"
                                            value="{{ old('time_date', \Carbon\Carbon::parse($madanimashwara->time_date)->format('Y-m-d\TH:i')) }}">
                                        <span class="text-danger error-message" id="time_date_error"></span>
                                        @error('time_date')
                                            <span class="text-danger">{{ $message }}</span>
                                        @enderror
                                    </div>
                                </div>
                                @include('admin.custom.get_user_wise_hierarchy_data')
                            </div>
                            <div class="row g-3" id="hierarchyRow">
                                <!-- Dynamic hierarchy dropdowns will be added here -->
                            </div>
                            <div class="card-body main-switch main-switch-color switch-unchecked switch_border">
                                <div class="switch-primary switch-unchecked-primary switch-border-primary my-3">
                                    <input class="toggle m-3" id="selectAllSwitch" type="checkbox" name="select_all"
                                        onchange="toggleSelectAll()">
                                    <label for="selectAllSwitch" style="font-size: 15px;font-weight:bold">Select All</label>
                                </div>
                            </div>
                            <div class="button-container">
                                <button class="btn btn-outline-primary me-3" type="submit" id="saveButton">Update</button>
                                <button class="btn btn-outline-primary" type="button" onclick="search()">Search</button>
                            </div>
                            <div style="margin-top:40px">
                                <div id="searchResults" class="search-results-container">
                                    @if (isset($searchResults) && !empty($searchResults))
                                        @foreach ($searchResults as $id => $value)
                                            <div class="result-item">
                                                <div class="check-container">
                                                    <input type="checkbox" class="result-checkbox" name="hierarchy_ids[]"
                                                        value="{{ $id }}" />
                                                    <span class="checkmark check-info ms-2"></span>
                                                    <span>{{ $value }}</span>
                                                    </label>
                                                </div>
                                            </div>
                                        @endforeach
                                    @endif
                                </div>
                            </div>
                        </form>
                    </div>
                </div>
            </div>
        </div>
        </div>
    </main>
@endsection
@section('script')
    <script>
        window.hierarchyDetails = @json($hierarchyDetails);
    </script>
    @if (session('user_role_levels.user_type') === 'Nigran')
        <script src="{{ asset('js/madani-mashwara/edit.js') }}"></script>
        <script src="{{ asset('js/custom/no_hierarchi_wise_data.js') }}"></script>
    @else
        <script src="{{ asset('js/madani-mashwara/edit.js') }}"></script>
        <script src="{{ asset('js/custom/hierarchy_wise_data.js') }}"></script>
    @endif
@endsection
