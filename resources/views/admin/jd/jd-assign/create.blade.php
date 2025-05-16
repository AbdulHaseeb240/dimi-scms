@extends('layout.master')

@section('title', 'Jadwal Assign')
@section('heading', 'Jadwal Assign')

@section('main-content')
    <main>
        <div class="container-fluid">
            @include('partials.breadcrumb')

            <div class="col-12">
                <div class="card">
                    <div class="card-header d-flex flex-column gap-2 mt-5">
                        <h5>Jadwal Assign </h5>

                        @if (session('success'))
                            <div class="alert alert-success alert-dismissible fade show" role="alert">
                                {{ session('success') }}
                                <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                            </div>
                        @endif
                        @if (session('error') || isset($error))
                            <div class="alert alert-danger alert-dismissible fade show" role="alert">
                                {{ session('error') ?? $error }}
                                <button type="button" class="btn-close" data-bs-dismiss="alert"
                                    aria-label="Close"></button>
                            </div>
                        @endif
                        <div id="validationError" class="alert alert-danger alert-dismissible fade show d-none"
                            role="alert">
                            <span id="validationErrorMessage"></span>
                            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                        </div>
                    </div>
                    <div class="card-body">
                        <form class="app-form rounded-control row g-3" id="searchForm" method="POST"
                            action="{{ route('jd-assign.store') }}">
                            @csrf
                            <div class="row g-3 first-row">
                                <div class="col-md-3">
                                    <label class="form-label" for="year">Year:</label>
                                    <select class="form-select " id="year" name="year">
                                        <option value="" disabled>Select Year</option>
                                    </select>
                                    <span class="text-danger error-message" id="year_error"></span>
                                    @error('year')
                                        <span class="text-danger">{{ $message }}</span>
                                    @enderror
                                </div>

                                <div class="col-md-3">
                                    <label class="form-label" for="month">Month:</label>
                                    <select class="form-select select2-icons" id="month" name="month">
                                        <option value="" disabled>Select Month</option>
                                    </select>
                                    <span class="text-danger error-message" id="month_error"></span>
                                    @error('month')
                                        <span class="text-danger">{{ $message }}</span>
                                    @enderror
                                </div>

                                <div class="col-md-3">
                                    <label class="form-label" for="role_selection">Selection:</label>
                                    <select name="role_selection" id="role_selection" class="form-select"
                                        onchange="toggleDropdowns()">
                                        <option value="">Select Role</option>
                                        @if (isset($selections) && is_array($selections))
                                            @foreach ($selections as $selection)
                                                <option value="{{ $selection }}"
                                                    {{ old('role_selection') == $selection ? 'selected' : '' }}>
                                                    {{ $selection }}
                                                </option>
                                            @endforeach
                                        @endif
                                    </select>
                                    <span class="text-danger error-message" id="role_selection_error"></span>
                                    @error('role_selection')
                                        <span class="text-danger">{{ $message }}</span>
                                    @enderror
                                </div>

                                <div class="col-md-3">
                                    <label for="pms_country_id" class="form-label">Country:</label>
                                    <select name="pms_country_id" id="pms_country_id" class="form-select select2-icons"
                                        onchange="loadClients()">
                                        <option value="">Select Country</option>
                                        @if (isset($countries) && is_array($countries))
                                            @foreach ($countries as $country)
                                                <option value="{{ $country['id'] }}">{{ $country['name'] }}</option>
                                            @endforeach
                                        @endif
                                    </select>
                                    <span class="text-danger error-message" id="pms_country_id_error"></span>
                                    @error('pms_country_id')
                                        <span class="text-danger">{{ $message }}</span>
                                    @enderror
                                </div>
                            </div>

                            <div class="row g-3 second-row">
                                <div class="col-md-3">
                                    <label for="client_id" class="form-label">Client:</label>
                                    <select name="client_id" id="client_id" class="form-select select2-icons"
                                        onchange="loadHierarchyLevels()">
                                        <option value="">Select Client</option>
                                    </select>
                                    <span class="text-danger error-message" id="client_id_error"></span>
                                    @error('client_id')
                                        <span class="text-danger">{{ $message }}</span>
                                    @enderror
                                </div>

                                <div class="col-md-3" id="department_container">
                                    <label for="department_id" class="form-label">Department:</label>
                                    <select name="department_id" id="department_id" class="form-select select2-icons"
                                        onchange="clearSearchResults()">
                                        <option value="">Select Department</option>
                                    </select>
                                    <span class="text-danger error-message" id="department_id_error"></span>
                                    @error('department_id')
                                        <span class="text-danger">{{ $message }}</span>
                                    @enderror
                                </div>

                                <div class="col-md-3" id="level_container">
                                    <label class="form-label" for="level">Level:</label>
                                    <select name="level" id="level" class="form-select select2-icons"
                                        onchange="loadDependentHierarchies()">
                                        <option value="">Select Level</option>
                                    </select>
                                    <span class="text-danger error-message" id="level_error"></span>
                                    @error('level')
                                        <span class="text-danger">{{ $message }}</span>
                                    @enderror
                                </div>

                                <div class="col-md-3">
                                    <label class="form-label" for="jadwal_id">Jadwal List:</label>
                                    <select name="jadwal_id" id="jadwal_id" class="form-select select2-icons">
                                        <option value="">Select Dadwal</option>
                                        @if (isset($jadwal_list) && $jadwal_list->isNotEmpty())

                                            @foreach ($jadwal_list as $jadwal)
                                                <option value="{{ $jadwal->id }}">{{ $jadwal->jadwal_title }}</option>
                                            @endforeach
                                        @endif
                                    </select>
                                    <span class="text-danger error-message" id="jadwal_id_error"></span>
                                    @error('jadwal_id')
                                        <span class="text-danger">{{ $message }}</span>
                                    @enderror
                                </div>


                                <div class="row g-3" id="hierarchyRow">
                                    <!-- Dynamic hierarchy dropdowns will be added here -->
                                </div>



                                <div class="card-body main-switch main-switch-color switch-unchecked switch_border">
                                    <div class="switch-primary switch-unchecked-primary switch-border-primary my-3">
                                        <input class="toggle m-3" id="selectAllSwitch" type="checkbox" name="select_all"
                                            onchange="toggleSelectAll()">
                                        <label for="selectAllSwitch" style="font-size: 15px;font-weight:bold">Select
                                            All</label>
                                    </div>
                                </div>

                                <div class="button-container">
                                    <button class="btn btn-light-primary me-3 px-5" type="submit"
                                        id="saveButton">Save <i class="ti ti-chevrons-right animate__animated animate__fadeOutRight  animate__infinite animate__fast"></i></button>
                                    <button class="btn btn-light-success px-5" type="button"
                                        onclick="search()">Search <i class="ti ti-chevrons-right animate__animated animate__fadeOutRight  animate__infinite animate__fast"></i></button>
                                </div>
                                <div style="margin-top:40px">
                                    <div id="searchResults" class="search-results-container">
                                        @if (isset($searchResults) && !empty($searchResults))
                                            @foreach ($searchResults as $id => $value)
                                                <div class="result-item">
                                                    <div class="check-container">
                                                        <input type="checkbox" class="result-checkbox"
                                                            name="hierarchy_ids[]" value="{{ $id }}" />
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
    </main>
@endsection
@section('script')
    <script>
        window.years = @json($years);
        window.months = @json($months);
        window.csrfToken = '{{ csrf_token() }}';
        window.routes = {
            searchHierarchy: '{{ route('search.hierarchy') }}',
            clients: '{{ route('clients') }}',
            clientDepartments: '{{ route('client.departments') }}',
            hierarchyLevels: '{{ route('hier.levels') }}',
            orgHierDetail: '{{ route('org.hier.detail') }}'
        };
    </script>
    <script src="{{ asset('js/jd/jd-assign-create.js') }}"></script>
@endsection
