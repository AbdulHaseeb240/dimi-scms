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

    .copy-btn {
        border: none;
        background: none;
        cursor: pointer;
        padding: 5px;
        margin-left: 10px;
    }

    .copy-btn i {
        font-size: 16px;
        color: gray;
    }

    .copyable-text {
        margin-right: 10px;
    }

    .select2-results__option.hide-above-level {
        display: none !important;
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
                            <div class="col-md-6">
                                <label class="form-label" for="year">Year:</label>
                                <select class="form-select " id="year" name="year">
                                    <option value="" disabled>Select Year</option>
                                </select>
                                <span class="text-danger error-message" id="year_error"></span>
                                @error('year')
                                <span class="text-danger">{{ $message }}</span>
                                @enderror
                            </div>

                            <div class="col-md-6">
                                <label class="form-label" for="month">Month:</label>
                                <select class="form-select select2-icons" id="month" name="month">
                                    <option value="" disabled>Select Month</option>
                                </select>
                                <span class="text-danger error-message" id="month_error"></span>
                                @error('month')
                                <span class="text-danger">{{ $message }}</span>
                                @enderror
                            </div>
                        </div>

                        @include('admin.custom.get_user_wise_hierarchy_data')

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

    const sessionClientId = "{{ session('user_role_levels.client_id') }}";
    const sessionHierarchyLevelId = "{{ session('user_role_levels.org_hier_level_id') }}";
    const sessionDepartmentId = "{{ session('user_role_levels.user_dept_id') }}";
    window.hierarchyDetails = @json($hierarchyDetails);
</script>
<script src="{{ asset('js/jd/view.js') }}"></script>
<script src="{{ asset('js/custom/hierarchy_wise_data.js') }}"></script>

@endsection