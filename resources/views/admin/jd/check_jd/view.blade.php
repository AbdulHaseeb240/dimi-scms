@extends('layout.master')

@section('title', 'JD Check')
@section('heading', 'JD Check')
<style>
    /* Responsive adjustments for breadcrumb and button */
    @media (max-width: 767.98px) {
            .breadcrumb-button-row .col-12:not(:last-child) {
                margin-bottom: 0.5rem;
            }
        }
</style>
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
            </div>

            <div class="col-12">
                <div class="card">
                    <div class="card-body">
                        <form class="app-form rounded-control row g-3" id="searchForms" method="POST"
                            action="{{ route('search.selected_jd') }}">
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
                                    <select name="role_selection" id="role_selection" class="form-select "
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
                                <div class="row g-3" id="hierarchyRow">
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
                                </div>
                             
                                <div class="row g-3 second-row ">
                                    <div style="margin-top:40px jdTableBody">
                                        <div class="table-responsive">
                                            <table class="table table-bordered table-striped" id="jdTable">
                                                <thead>
                                                    <tr>
                                                        <th>JD Name</th>
                                                    </tr>
                                                </thead>
                                                <tbody id="jdTableBody">
                                                    <!-- Dynamic rows will be added here -->
                                                </tbody>
                                            </table>
                                            <div id="searchResults" class="search-results-container">
                                            </div>
                                        </div>
                                    </div>
                                </div>

                                <div class="button-container">
                                    <button class="btn btn-outline-primary px-4" type="submit">Search</button>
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
        window.years = JSON.parse('{!! json_encode($years) !!}');
        window.monthNames = JSON.parse('{!! json_encode($months) !!}');

         window.AppRoutes = {
            searchHierarchy: "{{ route('search.hierarchy') }}",
            clients: "{{ route('clients') }}",
            clientDepartments: "{{ route('client.departments') }}",
            hierLevels: "{{ route('hier.levels') }}",
            orgHierDetail: "{{ route('org.hier.detail') }}"
        };
        window.CSRF_TOKEN = "{{ csrf_token() }}";
       
    </script>
    <script src="{{ asset('js/jd/view.js') }}"></script>
@endsection
